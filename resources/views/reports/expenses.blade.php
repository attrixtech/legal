@extends('layouts.app')

@section('title', 'Expenses Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <a href="{{ route('reports.index') }}" class="text-secondary small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Reports Hub</a>
        <h1 class="page-title mt-1">Practice Expenses Report</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (CSV)
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-primary">
            <i class="bi bi-printer me-1"></i> Print / Save PDF
        </button>
    </div>
</div>

<div class="card mb-3 no-print">
    <div class="card-body p-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    <option value="court_fees" {{ request('category') == 'court_fees' ? 'selected' : '' }}>Court Fees</option>
                    <option value="travel" {{ request('category') == 'travel' ? 'selected' : '' }}>Travel</option>
                    <option value="filing_stamp" {{ request('category') == 'filing_stamp' ? 'selected' : '' }}>Filing & Stamp</option>
                    <option value="printing_photocopy" {{ request('category') == 'printing_photocopy' ? 'selected' : '' }}>Printing & Photocopy</option>
                    <option value="miscellaneous" {{ request('category') == 'miscellaneous' ? 'selected' : '' }}>Miscellaneous</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                <a href="{{ route('reports.expenses') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><strong>{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</strong> &mdash; Expenses ({{ $expenses->count() }} vouchers)</span>
        <span class="fw-bold text-danger">Total Expenses: {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($totalExpenses, 2) }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Expense #</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Case #</th>
                        <th>Vendor / Payee</th>
                        <th>Billable</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $e)
                        <tr>
                            <td class="fw-semibold">{{ $e->expense_number }}</td>
                            <td>{{ $e->expense_date->format('d M Y') }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $e->category)) }}</td>
                            <td>{{ $e->legalCase->case_number ?? 'General' }}</td>
                            <td>{{ $e->vendor_or_payee ?: '—' }}</td>
                            <td>{{ $e->is_billable ? 'Yes' : 'No' }}</td>
                            <td class="text-end fw-semibold text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($e->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No expenses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
