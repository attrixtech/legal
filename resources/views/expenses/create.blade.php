@extends('layouts.app')

@section('title', 'Record Expense')

@section('content')
<div class="mb-3">
    <a href="{{ route('expenses.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Expenses
    </a>
    <h1 class="page-title mt-1">Record Practice / Case Expense</h1>
</div>

<div class="card">
    <div class="card-header">Expense Voucher Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data">
            @csrf

            @if(request()->has('redirect_to_case'))
                <input type="hidden" name="redirect_to_case" value="1">
            @endif

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Expense Number (Auto)</label>
                    <input type="text" class="form-control bg-light" value="{{ $suggestedNumber }}" readonly>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Expense Category <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        <option value="court_fees" {{ old('category') == 'court_fees' ? 'selected' : '' }}>Court Fees & Judicial Stamps</option>
                        <option value="travel" {{ old('category') == 'travel' ? 'selected' : '' }}>Travel & Outstation Conveyance</option>
                        <option value="filing_stamp" {{ old('category') == 'filing_stamp' ? 'selected' : '' }}>Filing, Stamp Duty & Notarization</option>
                        <option value="printing_photocopy" {{ old('category') == 'printing_photocopy' ? 'selected' : '' }}>Documentation, Printing & Photocopy</option>
                        <option value="clerkage" {{ old('category') == 'clerkage' ? 'selected' : '' }}>Clerkage & Typing Charges</option>
                        <option value="advocate_commission" {{ old('category') == 'advocate_commission' ? 'selected' : '' }}>Advocate Commission / Inspection</option>
                        <option value="process_server" {{ old('category') == 'process_server' ? 'selected' : '' }}>Process Server / Speed Post / Courier</option>
                        <option value="miscellaneous" {{ old('category', 'miscellaneous') == 'miscellaneous' ? 'selected' : '' }}>Miscellaneous</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Associated Case (Optional)</label>
                    <select name="case_id" class="form-select">
                        <option value="">General Office Expense</option>
                        @foreach($cases as $case)
                            <option value="{{ $case->id }}" {{ (old('case_id', $selectedCaseId) == $case->id) ? 'selected' : '' }}>
                                {{ $case->case_number }} - {{ $case->case_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Amount ({{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control fw-bold text-danger" value="{{ old('amount') }}" required placeholder="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Expense Date <span class="text-danger">*</span></label>
                    <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                    <select name="payment_method" class="form-select" required>
                        <option value="cash" {{ old('payment_method', 'cash') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="upi" {{ old('payment_method') == 'upi' ? 'selected' : '' }}>UPI</option>
                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
                        <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Vendor / Payee</label>
                    <input type="text" name="vendor_or_payee" class="form-control" value="{{ old('vendor_or_payee') }}" placeholder="e.g. Court Treasury / Stamp Vendor">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Notes / Particulars</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Purpose of expenditure...">{{ old('notes') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Attach Bill / Receipt (Optional)</label>
                    <input type="file" name="receipt_file" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-center pt-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_billable" value="1" class="form-check-input" id="is_billable" {{ old('is_billable') ? 'checked' : '' }}>
                        <label class="form-check-label small fw-medium" for="is_billable">
                            Billable to Client
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-check2 me-1"></i> Save Expense
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
