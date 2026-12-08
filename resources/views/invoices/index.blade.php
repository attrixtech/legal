@extends('layouts.app')

@section('title', 'Invoices & Fee Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Invoices & Professional Fees</h1>
        <div class="text-muted small">Manage fee billings, retainers, consultation charges, and outstanding dues</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('payments.create') }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-cash me-1"></i> Record Payment
        </a>
        <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-receipt-cutoff me-1"></i> Create Fee Invoice
        </a>
    </div>
</div>

<!-- Highlight Metrics -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="stat-label">Total Invoiced</div>
                <div class="stat-value">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($totalInvoiced, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></div>
            <div>
                <div class="stat-label">Total Collected</div>
                <div class="stat-value text-success">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($totalCollected, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-clock-history"></i></div>
            <div>
                <div class="stat-label">Total Outstanding Dues</div>
                <div class="stat-value text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($totalOutstanding, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('invoices.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search invoice #, client name, title..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid Only</option>
                    <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid in Full</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="client_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Clients</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ request('client_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                @if(request()->anyFilled(['search', 'status', 'client_id', 'case_id']))
                    <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Invoices Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Client & Case</th>
                        <th>Fee Type & Description</th>
                        <th>Invoice Date</th>
                        <th>Due Date</th>
                        <th class="text-end">Total Amount</th>
                        <th class="text-end">Balance Due</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td>
                                <a href="{{ route('invoices.show', $inv->id) }}" class="fw-semibold text-primary text-decoration-none">
                                    {{ $inv->invoice_number }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-medium text-dark">
                                    {{ $inv->client->name ?? 'Client' }}
                                </div>
                                @if($inv->legalCase)
                                    <div class="text-muted small" style="font-size: 11px;">
                                        <i class="bi bi-folder2 me-1"></i> {{ $inv->legalCase->case_number }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst(str_replace('_', ' ', $inv->fee_type)) }}</span>
                                <div class="text-dark small mt-1">{{ $inv->title }}</div>
                            </td>
                            <td>{{ $inv->invoice_date->format('d M Y') }}</td>
                            <td>
                                @if($inv->due_date)
                                    <span class="{{ $inv->balance_amount > 0 && $inv->due_date->isPast() ? 'text-danger fw-semibold' : 'text-muted' }}">
                                        {{ $inv->due_date->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end fw-semibold">
                                {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($inv->total_amount, 2) }}
                            </td>
                            <td class="text-end fw-bold {{ $inv->balance_amount > 0 ? 'text-danger' : 'text-success' }}">
                                {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($inv->balance_amount, 2) }}
                            </td>
                            <td>
                                @if($inv->status === 'paid')
                                    <span class="badge bg-success-subtle text-success">Paid</span>
                                @elseif($inv->status === 'partially_paid')
                                    <span class="badge bg-warning-subtle text-warning">Partially Paid</span>
                                @elseif($inv->status === 'cancelled')
                                    <span class="badge bg-secondary-subtle text-secondary">Cancelled</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Unpaid</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('invoices.show', $inv->id) }}" class="btn btn-outline-secondary py-1 px-2" title="View & Print Invoice">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    @if($inv->balance_amount > 0)
                                        <a href="{{ route('payments.create', ['invoice_id' => $inv->id]) }}" class="btn btn-outline-success py-1 px-2" title="Record Payment">
                                            <i class="bi bi-cash"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('invoices.edit', $inv->id) }}" class="btn btn-outline-secondary py-1 px-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('invoices.destroy', $inv->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete invoice {{ $inv->invoice_number }}?')">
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
                            <td colspan="9" class="text-center py-4 text-muted">No fee invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($invoices->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection
