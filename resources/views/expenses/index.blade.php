@extends('layouts.app')

@section('title', 'Expense Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Expense Management</h1>
        <div class="text-muted small">Track court fees, stamp duties, travel, documentation, clerkage & miscellaneous expenses</div>
    </div>
    <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Record Expense
    </a>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-6">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-wallet2"></i></div>
            <div>
                <div class="stat-label">Filtered Total Expenses</div>
                <div class="stat-value text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($totalExpenses, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="stat-label">Client-Billable Expenses</div>
                <div class="stat-value text-info">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($billableTotal, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('expenses.index') }}" class="row g-2 align-items-center">
            <div class="col-6 col-md-3">
                <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <option value="court_fees" {{ request('category') == 'court_fees' ? 'selected' : '' }}>Court Fees & Stamps</option>
                    <option value="travel" {{ request('category') == 'travel' ? 'selected' : '' }}>Travel & Conveyance</option>
                    <option value="filing_stamp" {{ request('category') == 'filing_stamp' ? 'selected' : '' }}>Filing & Stamp Duty</option>
                    <option value="printing_photocopy" {{ request('category') == 'printing_photocopy' ? 'selected' : '' }}>Printing & Photocopy</option>
                    <option value="clerkage" {{ request('category') == 'clerkage' ? 'selected' : '' }}>Clerkage / Typing</option>
                    <option value="advocate_commission" {{ request('category') == 'advocate_commission' ? 'selected' : '' }}>Advocate Commission</option>
                    <option value="process_server" {{ request('category') == 'process_server' ? 'selected' : '' }}>Process Server / Courier</option>
                    <option value="miscellaneous" {{ request('category') == 'miscellaneous' ? 'selected' : '' }}>Miscellaneous</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="case_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Cases</option>
                    @foreach($cases as $case)
                        <option value="{{ $case->id }}" {{ request('case_id') == $case->id ? 'selected' : '' }}>
                            {{ $case->case_number }} - {{ Str::limit($case->case_title, 20) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" title="From Date">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" title="To Date">
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                @if(request()->anyFilled(['category', 'case_id', 'billable', 'date_from', 'date_to']))
                    <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Expenses Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Expense #</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Case Reference</th>
                        <th>Vendor / Payee</th>
                        <th>Billable</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $exp)
                        <tr>
                            <td class="fw-semibold">{{ $exp->expense_number }}</td>
                            <td>{{ $exp->expense_date->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst(str_replace('_', ' ', $exp->category)) }}</span>
                                @if($exp->notes)
                                    <div class="text-muted small">{{ Str::limit($exp->notes, 45) }}</div>
                                @endif
                            </td>
                            <td>
                                @if($exp->legalCase)
                                    <a href="{{ route('cases.show', $exp->legalCase->id) }}" class="text-primary text-decoration-none fw-medium">
                                        {{ $exp->legalCase->case_number }}
                                    </a>
                                @else
                                    <span class="text-muted">General Office</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $exp->vendor_or_payee ?: '—' }}</div>
                                <small class="text-muted">{{ strtoupper($exp->payment_method) }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $exp->is_billable ? 'bg-primary-subtle text-primary' : 'bg-light text-muted' }}">
                                    {{ $exp->is_billable ? 'Yes' : 'Firm' }}
                                </span>
                            </td>
                            <td class="text-end fw-bold text-danger">
                                {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($exp->amount, 2) }}
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    @if($exp->receipt_file)
                                        <a href="{{ asset('storage/' . $exp->receipt_file) }}" target="_blank" class="btn btn-outline-secondary py-1 px-2" title="View Receipt">
                                            <i class="bi bi-paperclip"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('expenses.edit', $exp->id) }}" class="btn btn-outline-secondary py-1 px-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('expenses.destroy', $exp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete expense {{ $exp->expense_number }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger py-1 px-2" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No expenses recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($expenses->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $expenses->links() }}
        </div>
    @endif
</div>
@endsection
