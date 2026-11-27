<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['client', 'legalCase']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('case_id')) {
            $query->where('case_id', $request->case_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                  ->orWhere('title', 'LIKE', "%{$search}%")
                  ->orWhereHas('client', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $invoices = $query->orderBy('invoice_date', 'desc')->paginate(15)->withQueryString();

        $totalInvoiced = Invoice::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalCollected = Invoice::where('status', '!=', 'cancelled')->sum('paid_amount');
        $totalOutstanding = Invoice::where('status', '!=', 'cancelled')->sum('balance_amount');

        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();

        return view('invoices.index', compact('invoices', 'totalInvoiced', 'totalCollected', 'totalOutstanding', 'clients', 'cases'));
    }

    public function create(Request $request)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $selectedClientId = $request->query('client_id');
        $selectedCaseId = $request->query('case_id');
        $suggestedNumber = Invoice::generateInvoiceNumber();

        return view('invoices.create', compact('clients', 'cases', 'selectedClientId', 'selectedCaseId', 'suggestedNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'case_id' => ['nullable', 'exists:cases,id'],
            'title' => ['required', 'string', 'max:200'],
            'fee_type' => ['required', 'in:professional_fee,consultation,retainer,drafting,appearance,court_fee,misc'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $subtotal = (float) $validated['subtotal'];
        $taxPercent = (float) ($validated['tax_percentage'] ?? 0);
        $taxAmount = round(($subtotal * $taxPercent) / 100, 2);
        $discount = (float) ($validated['discount_amount'] ?? 0);
        $totalAmount = max(0, round(($subtotal + $taxAmount) - $discount, 2));

        $validated['invoice_number'] = Invoice::generateInvoiceNumber();
        $validated['tax_percentage'] = $taxPercent;
        $validated['tax_amount'] = $taxAmount;
        $validated['discount_amount'] = $discount;
        $validated['total_amount'] = $totalAmount;
        $validated['paid_amount'] = 0.00;
        $validated['balance_amount'] = $totalAmount;
        $validated['status'] = $totalAmount == 0 ? 'paid' : 'unpaid';
        $validated['created_by'] = auth()->id();

        $invoice = Invoice::create($validated);

        ActivityLog::record(
            'invoice_created',
            "Invoice raised: {$invoice->invoice_number} for {$invoice->client->name} (Total: {$invoice->total_amount})",
            $invoice
        );

        return redirect()->route('invoices.show', $invoice->id)->with('success', 'Fee invoice generated successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'legalCase', 'payments.recipient', 'creator']);
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();

        return view('invoices.edit', compact('invoice', 'clients', 'cases'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'fee_type' => ['required', 'in:professional_fee,consultation,retainer,drafting,appearance,court_fee,misc'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $subtotal = (float) $validated['subtotal'];
        $taxPercent = (float) ($validated['tax_percentage'] ?? 0);
        $taxAmount = round(($subtotal * $taxPercent) / 100, 2);
        $discount = (float) ($validated['discount_amount'] ?? 0);
        $totalAmount = max(0, round(($subtotal + $taxAmount) - $discount, 2));

        $validated['tax_percentage'] = $taxPercent;
        $validated['tax_amount'] = $taxAmount;
        $validated['discount_amount'] = $discount;
        $validated['total_amount'] = $totalAmount;

        $invoice->update($validated);
        $invoice->recalculateBalances();

        return redirect()->route('invoices.show', $invoice->id)->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoiceNumber = $invoice->invoice_number;
        $invoice->delete();

        ActivityLog::record('invoice_deleted', "Invoice {$invoiceNumber} deleted", $invoice);

        return redirect()->route('invoices.index')->with('success', "Invoice {$invoiceNumber} deleted.");
    }
}
