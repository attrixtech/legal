@extends('layouts.app')

@section('title', 'Payments & Receipts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Payments & Money Receipts</h1>
        <div class="text-muted small">Track fee collections, advances, partial payments, and print client receipts</div>
    </div>
    <a href="{{ route('payments.create') }}" class="btn btn-sm btn-success">
        <i class="bi bi-plus-lg me-1"></i> Record Payment
    </a>
</div>

<!-- Summary Card -->
<div class="card stat-card mb-3">
    <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-cash-stack"></i></div>
    <div>
        <div class="stat-label">Total Verified Collections</div>
        <div class="stat-value text-success">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($totalCollected, 2) }}</div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('payments.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Receipt #, ref, client..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <select name="payment_method" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Methods</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="upi" {{ request('payment_method') == 'upi' ? 'selected' : '' }}>UPI</option>
                    <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="cheque" {{ request('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                    <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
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
            <div class="col-6 col-md-2">
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" title="From Date">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" title="To Date">
            </div>
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Go</button>
                @if(request()->anyFilled(['search', 'payment_method', 'client_id', 'date_from', 'date_to']))
                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Payments Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Receipt #</th>
                        <th>Date</th>
                        <th>Client & Case</th>
                        <th>Invoice</th>
                        <th>Method & Ref</th>
                        <th class="text-end">Amount Received</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pmt)
                        <tr>
                            <td>
                                <a href="{{ route('payments.receipt', $pmt->id) }}" class="fw-semibold text-primary text-decoration-none">
                                    {{ $pmt->payment_number }}
                                </a>
                            </td>
                            <td>{{ $pmt->payment_date->format('d M Y') }}</td>
                            <td>
                                <div class="fw-medium">{{ $pmt->client->name ?? 'Client' }}</div>
                                @if($pmt->legalCase)
                                    <small class="text-muted">{{ $pmt->legalCase->case_number }}</small>
                                @endif
                            </td>
                            <td>
                                @if($pmt->invoice)
                                    <a href="{{ route('invoices.show', $pmt->invoice->id) }}" class="text-dark text-decoration-none small">
                                        {{ $pmt->invoice->invoice_number }}
                                    </a>
                                @else
                                    <span class="badge bg-info-subtle text-info">Advance / Retainer</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ strtoupper(str_replace('_', ' ', $pmt->payment_method)) }}</span>
                                @if($pmt->transaction_reference || $pmt->cheque_number)
                                    <div class="text-muted small">{{ $pmt->transaction_reference ?: 'Chq: ' . $pmt->cheque_number }}</div>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-success">
                                {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($pmt->amount, 2) }}
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('payments.receipt', $pmt->id) }}" class="btn btn-outline-secondary py-1 px-2" title="Print Receipt">
                                        <i class="bi bi-printer"></i> Receipt
                                    </a>
                                    <form action="{{ route('payments.destroy', $pmt->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete payment receipt {{ $pmt->payment_number }}? Invoice balance will be recalculated.')">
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
                            <td colspan="7" class="text-center py-4 text-muted">No payments recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payments->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $payments->links() }}
        </div>
    @endif
</div>
@endsection
