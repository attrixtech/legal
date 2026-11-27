<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['client', 'legalCase', 'invoice', 'recipient']);

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'LIKE', "%{$search}%")
                  ->orWhere('transaction_reference', 'LIKE', "%{$search}%")
                  ->orWhere('cheque_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('client', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $payments = $query->orderBy('payment_date', 'desc')->paginate(15)->withQueryString();
        $totalCollected = Payment::where('status', 'completed')->sum('amount');

        $clients = Client::where('status', 'active')->orderBy('name')->get();

        return view('payments.index', compact('payments', 'totalCollected', 'clients'));
    }

    public function create(Request $request)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $invoices = Invoice::whereIn('status', ['unpaid', 'partially_paid'])->with('client')->get();

        $selectedInvoiceId = $request->query('invoice_id');
        $selectedClientId = $request->query('client_id');
        $selectedCaseId = $request->query('case_id');

        $prefillInvoice = $selectedInvoiceId ? Invoice::find($selectedInvoiceId) : null;
        if ($prefillInvoice) {
            $selectedClientId = $prefillInvoice->client_id;
            $selectedCaseId = $prefillInvoice->case_id;
        }

        $suggestedReceiptNumber = Payment::generateReceiptNumber();
        $idempotencyKey = Str::random(32);

        return view('payments.create', compact(
            'clients',
            'cases',
            'invoices',
            'selectedInvoiceId',
            'selectedClientId',
            'selectedCaseId',
            'prefillInvoice',
            'suggestedReceiptNumber',
            'idempotencyKey'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'invoice_id' => ['nullable', 'exists:invoices,id'],
            'case_id' => ['nullable', 'exists:cases,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,bank_transfer,upi,cheque,card,online,demand_draft'],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'cheque_number' => ['nullable', 'string', 'max:50'],
            'cheque_date' => ['nullable', 'date'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'idempotency_key' => ['required', 'string', 'max:64'],
        ]);

        // Prevent accidental duplicate submission via idempotency key
        $existing = Payment::where('idempotency_key', $validated['idempotency_key'])->first();
        if ($existing) {
            return redirect()->route('payments.receipt', $existing->id)
                ->with('info', 'Payment has already been recorded.');
        }

        DB::beginTransaction();
        try {
            $validated['payment_number'] = Payment::generateReceiptNumber();
            $validated['status'] = 'completed';
            $validated['received_by'] = auth()->id();

            // If invoice is selected, ensure case_id is linked if empty
            if (!empty($validated['invoice_id']) && empty($validated['case_id'])) {
                $inv = Invoice::find($validated['invoice_id']);
                if ($inv && $inv->case_id) {
                    $validated['case_id'] = $inv->case_id;
                }
            }

            $payment = Payment::create($validated);

            if ($payment->invoice_id) {
                $payment->invoice->recalculateBalances();
            }

            ActivityLog::record(
                'payment_received',
                "Payment received: {$payment->payment_number} of {$payment->amount} from {$payment->client->name} via " . strtoupper($payment->payment_method),
                $payment
            );

            DB::commit();

            return redirect()->route('payments.receipt', $payment->id)
                ->with('success', 'Payment recorded successfully. Money receipt generated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error recording payment: ' . $e->getMessage());
        }
    }

    public function receipt(Payment $payment)
    {
        $payment->load(['client', 'legalCase', 'invoice', 'recipient']);
        return view('payments.receipt', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        $paymentNum = $payment->payment_number;
        $invoice = $payment->invoice;

        DB::beginTransaction();
        try {
            $payment->delete();
            if ($invoice) {
                $invoice->recalculateBalances();
            }

            ActivityLog::record('payment_deleted', "Payment {$paymentNum} removed", $payment);

            DB::commit();
            return redirect()->route('payments.index')->with('success', "Payment receipt {$paymentNum} deleted.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error deleting payment: ' . $e->getMessage());
        }
    }
}
