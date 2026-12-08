<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\Hearing;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Setting;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function cases(Request $request)
    {
        $query = LegalCase::with(['client', 'category', 'court']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('case_category_id', $request->category_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('filing_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('filing_date', '<=', $request->date_to);
        }

        if ($request->export === 'excel') {
            return $this->exportCasesCsv($query->get());
        }

        $cases = $query->orderBy('id', 'desc')->get();
        $isPrint = $request->query('print') == '1';

        return view('reports.cases', compact('cases', 'isPrint'));
    }

    public function clients(Request $request)
    {
        $query = Client::withCount('cases');

        if ($request->filled('type')) {
            $query->where('client_type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->export === 'excel') {
            return $this->exportClientsCsv($query->get());
        }

        $clients = $query->orderBy('name')->get();
        $isPrint = $request->query('print') == '1';

        return view('reports.clients', compact('clients', 'isPrint'));
    }

    public function hearings(Request $request)
    {
        $query = Hearing::with(['legalCase.client', 'legalCase.court']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('hearing_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('hearing_date', '<=', $request->date_to);
        }

        if ($request->export === 'excel') {
            return $this->exportHearingsCsv($query->get());
        }

        $hearings = $query->orderBy('hearing_date', 'desc')->get();
        $isPrint = $request->query('print') == '1';

        return view('reports.hearings', compact('hearings', 'isPrint'));
    }

    public function collections(Request $request)
    {
        $query = Payment::with(['client', 'legalCase', 'invoice']);

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        if ($request->export === 'excel') {
            return $this->exportPaymentsCsv($query->get());
        }

        $payments = $query->orderBy('payment_date', 'desc')->get();
        $totalCollected = $payments->where('status', 'completed')->sum('amount');
        $isPrint = $request->query('print') == '1';

        return view('reports.collections', compact('payments', 'totalCollected', 'isPrint'));
    }

    public function pendingPayments(Request $request)
    {
        $query = Invoice::with(['client', 'legalCase'])
            ->whereIn('status', ['unpaid', 'partially_paid']);

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->export === 'excel') {
            return $this->exportPendingInvoicesCsv($query->get());
        }

        $invoices = $query->orderBy('due_date', 'asc')->get();
        $totalPending = $invoices->sum('balance_amount');
        $isPrint = $request->query('print') == '1';

        return view('reports.pending_payments', compact('invoices', 'totalPending', 'isPrint'));
    }

    public function expenses(Request $request)
    {
        $query = Expense::with(['legalCase', 'creator']);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        if ($request->export === 'excel') {
            return $this->exportExpensesCsv($query->get());
        }

        $expenses = $query->orderBy('expense_date', 'desc')->get();
        $totalExpenses = $expenses->sum('amount');
        $isPrint = $request->query('print') == '1';

        return view('reports.expenses', compact('expenses', 'totalExpenses', 'isPrint'));
    }

    public function profit(Request $request)
    {
        $year = (int) ($request->query('year') ?? Carbon::now()->year);

        $monthsData = [];
        $annualIncome = 0;
        $annualExpense = 0;

        for ($m = 1; $m <= 12; $m++) {
            $start = Carbon::createFromDate($year, $m, 1)->startOfMonth()->toDateString();
            $end = Carbon::createFromDate($year, $m, 1)->endOfMonth()->toDateString();

            $income = (float) Payment::where('status', 'completed')
                ->whereBetween('payment_date', [$start, $end])
                ->sum('amount');

            $expense = (float) Expense::whereBetween('expense_date', [$start, $end])
                ->sum('amount');

            $profit = $income - $expense;
            $annualIncome += $income;
            $annualExpense += $expense;

            $monthsData[] = [
                'month_name' => Carbon::createFromDate($year, $m, 1)->format('F'),
                'income' => $income,
                'expense' => $expense,
                'profit' => $profit,
            ];
        }

        $annualProfit = $annualIncome - $annualExpense;
        $isPrint = $request->query('print') == '1';

        if ($request->export === 'excel') {
            return $this->exportProfitCsv($year, $monthsData, $annualIncome, $annualExpense, $annualProfit);
        }

        return view('reports.profit', compact('year', 'monthsData', 'annualIncome', 'annualExpense', 'annualProfit', 'isPrint'));
    }

    // CSV Exporters
    protected function exportCasesCsv($cases): StreamedResponse
    {
        $prefix = \Illuminate\Support\Str::slug(config('branding.name'), '_');
        $filename = "{$prefix}_cases_" . date('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($cases) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Case Number', 'Title', 'Client', 'Category', 'Court', 'Registration No', 'CNR', 'Filing Date', 'Status', 'Next Hearing Date', 'Agreed Fee']);
            foreach ($cases as $c) {
                fputcsv($handle, [
                    $c->case_number,
                    $c->case_title,
                    $c->client ? $c->client->name : 'N/A',
                    $c->category ? $c->category->name : 'N/A',
                    $c->effective_court_name,
                    $c->registration_number,
                    $c->cnr_number,
                    $c->filing_date ? $c->filing_date->format('Y-m-d') : '',
                    ucfirst(str_replace('_', ' ', $c->status)),
                    $c->next_hearing_date ? $c->next_hearing_date->format('Y-m-d') : '',
                    $c->total_agreed_fee,
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    protected function exportClientsCsv($clients): StreamedResponse
    {
        $prefix = \Illuminate\Support\Str::slug(config('branding.name'), '_');
        $filename = "{$prefix}_clients_" . date('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($clients) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Client Code', 'Name', 'Type', 'Phone', 'Email', 'Company', 'City', 'Total Cases', 'Status']);
            foreach ($clients as $c) {
                fputcsv($handle, [
                    $c->client_code,
                    $c->name,
                    ucfirst($c->client_type),
                    $c->phone,
                    $c->email,
                    $c->company_name,
                    $c->city,
                    $c->cases_count,
                    ucfirst($c->status),
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    protected function exportHearingsCsv($hearings): StreamedResponse
    {
        $prefix = \Illuminate\Support\Str::slug(config('branding.name'), '_');
        $filename = "{$prefix}_hearings_" . date('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($hearings) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Hearing Date', 'Time', 'Case Number', 'Case Title', 'Client', 'Court Room', 'Purpose', 'Status', 'Next Date']);
            foreach ($hearings as $h) {
                fputcsv($handle, [
                    $h->hearing_date ? $h->hearing_date->format('Y-m-d') : '',
                    $h->hearing_time,
                    $h->legalCase ? $h->legalCase->case_number : '',
                    $h->legalCase ? $h->legalCase->case_title : '',
                    $h->legalCase && $h->legalCase->client ? $h->legalCase->client->name : '',
                    $h->court_room,
                    $h->purpose,
                    ucfirst($h->status),
                    $h->next_hearing_date ? $h->next_hearing_date->format('Y-m-d') : '',
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    protected function exportPaymentsCsv($payments): StreamedResponse
    {
        $prefix = \Illuminate\Support\Str::slug(config('branding.name'), '_');
        $filename = "{$prefix}_collections_" . date('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($payments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Receipt Number', 'Date', 'Client', 'Case Number', 'Payment Method', 'Reference No', 'Amount', 'Status']);
            foreach ($payments as $p) {
                fputcsv($handle, [
                    $p->payment_number,
                    $p->payment_date ? $p->payment_date->format('Y-m-d') : '',
                    $p->client ? $p->client->name : '',
                    $p->legalCase ? $p->legalCase->case_number : '',
                    strtoupper($p->payment_method),
                    $p->transaction_reference ?: $p->cheque_number,
                    $p->amount,
                    ucfirst($p->status),
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    protected function exportPendingInvoicesCsv($invoices): StreamedResponse
    {
        $prefix = \Illuminate\Support\Str::slug(config('branding.name'), '_');
        $filename = "{$prefix}_pending_payments_" . date('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($invoices) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Invoice No', 'Client', 'Case Number', 'Invoice Date', 'Due Date', 'Total Amount', 'Paid Amount', 'Balance Due', 'Status']);
            foreach ($invoices as $inv) {
                fputcsv($handle, [
                    $inv->invoice_number,
                    $inv->client ? $inv->client->name : '',
                    $inv->legalCase ? $inv->legalCase->case_number : '',
                    $inv->invoice_date ? $inv->invoice_date->format('Y-m-d') : '',
                    $inv->due_date ? $inv->due_date->format('Y-m-d') : '',
                    $inv->total_amount,
                    $inv->paid_amount,
                    $inv->balance_amount,
                    ucfirst(str_replace('_', ' ', $inv->status)),
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    protected function exportExpensesCsv($expenses): StreamedResponse
    {
        $prefix = \Illuminate\Support\Str::slug(config('branding.name'), '_');
        $filename = "{$prefix}_expenses_" . date('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($expenses) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Expense No', 'Date', 'Category', 'Case Number', 'Vendor / Payee', 'Payment Method', 'Amount', 'Billable to Client']);
            foreach ($expenses as $e) {
                fputcsv($handle, [
                    $e->expense_number,
                    $e->expense_date ? $e->expense_date->format('Y-m-d') : '',
                    ucfirst(str_replace('_', ' ', $e->category)),
                    $e->legalCase ? $e->legalCase->case_number : 'General',
                    $e->vendor_or_payee,
                    strtoupper($e->payment_method),
                    $e->amount,
                    $e->is_billable ? 'Yes' : 'No',
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    protected function exportProfitCsv($year, $monthsData, $annualIncome, $annualExpense, $annualProfit): StreamedResponse
    {
        $prefix = \Illuminate\Support\Str::slug(config('branding.name'), '_');
        $filename = "{$prefix}_profit_report_{$year}_" . date('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($monthsData, $annualIncome, $annualExpense, $annualProfit, $year) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ["Annual Practice Profit Report - {$year}"]);
            fputcsv($handle, ['Month', 'Fee Collections (Income)', 'Practice Expenses', 'Net Profit / Loss']);
            foreach ($monthsData as $row) {
                fputcsv($handle, [
                    $row['month_name'],
                    $row['income'],
                    $row['expense'],
                    $row['profit'],
                ]);
            }
            fputcsv($handle, ['Total Year', $annualIncome, $annualExpense, $annualProfit]);
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
