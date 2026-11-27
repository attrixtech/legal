<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\LegalCase;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['legalCase', 'creator']);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('case_id')) {
            $query->where('case_id', $request->case_id);
        }

        if ($request->filled('billable')) {
            $query->where('is_billable', $request->billable == '1');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(15)->withQueryString();
        $totalExpenses = (float) $query->sum('amount');
        $billableTotal = (float) (clone $query)->where('is_billable', true)->sum('amount');

        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();

        return view('expenses.index', compact('expenses', 'totalExpenses', 'billableTotal', 'cases'));
    }

    public function create(Request $request)
    {
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $selectedCaseId = $request->query('case_id');
        $suggestedNumber = Expense::generateExpenseNumber();

        return view('expenses.create', compact('cases', 'selectedCaseId', 'suggestedNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => ['nullable', 'exists:cases,id'],
            'category' => ['required', 'in:court_fees,travel,filing_stamp,printing_photocopy,clerkage,advocate_commission,process_server,miscellaneous'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,bank_transfer,upi,cheque,card'],
            'vendor_or_payee' => ['nullable', 'string', 'max:150'],
            'receipt_file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png'],
            'is_billable' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['expense_number'] = Expense::generateExpenseNumber();
        $validated['created_by'] = auth()->id();
        $validated['is_billable'] = $request->boolean('is_billable');

        if ($request->hasFile('receipt_file')) {
            $validated['receipt_file'] = $request->file('receipt_file')->store('expense_receipts', 'public');
        }

        $expense = Expense::create($validated);

        ActivityLog::record(
            'expense_created',
            "Expense recorded: {$expense->expense_number} - {$expense->category} (Amount: {$expense->amount})",
            $expense->legalCase
        );

        if ($request->has('redirect_to_case') && $expense->case_id) {
            return redirect()->route('cases.show', $expense->case_id)->with('success', 'Expense logged against case.');
        }

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully.');
    }

    public function edit(Expense $expense)
    {
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        return view('expenses.edit', compact('expense', 'cases'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'case_id' => ['nullable', 'exists:cases,id'],
            'category' => ['required', 'in:court_fees,travel,filing_stamp,printing_photocopy,clerkage,advocate_commission,process_server,miscellaneous'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,bank_transfer,upi,cheque,card'],
            'vendor_or_payee' => ['nullable', 'string', 'max:150'],
            'receipt_file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png'],
            'is_billable' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['is_billable'] = $request->boolean('is_billable');

        if ($request->hasFile('receipt_file')) {
            if ($expense->receipt_file && Storage::disk('public')->exists($expense->receipt_file)) {
                Storage::disk('public')->delete($expense->receipt_file);
            }
            $validated['receipt_file'] = $request->file('receipt_file')->store('expense_receipts', 'public');
        }

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->receipt_file && Storage::disk('public')->exists($expense->receipt_file)) {
            Storage::disk('public')->delete($expense->receipt_file);
        }

        $expense->delete();
        return back()->with('success', 'Expense deleted successfully.');
    }
}
