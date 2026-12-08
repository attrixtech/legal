@extends('layouts.app')

@section('title', 'Clients Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <a href="{{ route('reports.index') }}" class="text-secondary small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Reports Hub</a>
        <h1 class="page-title mt-1">Clients Directory Report</h1>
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
            <div class="col-md-4">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Client Types</option>
                    <option value="individual" {{ request('type') == 'individual' ? 'selected' : '' }}>Individual</option>
                    <option value="corporate" {{ request('type') == 'corporate' ? 'selected' : '' }}>Corporate</option>
                    <option value="organization" {{ request('type') == 'organization' ? 'selected' : '' }}>Organization</option>
                    <option value="government" {{ request('type') == 'government' ? 'selected' : '' }}>Government</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Apply Filter</button>
                <a href="{{ route('reports.clients') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><strong>{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</strong> &mdash; Clients Report ({{ $clients->count() }} records)</span>
        <span class="text-muted small">Generated: {{ date('d M Y, h:i A') }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>City</th>
                        <th class="text-center">Cases</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $c)
                        <tr>
                            <td class="fw-semibold">{{ $c->client_code }}</td>
                            <td>{{ $c->name }}</td>
                            <td>{{ ucfirst($c->client_type) }}</td>
                            <td>{{ $c->phone }}</td>
                            <td>{{ $c->email ?: '—' }}</td>
                            <td>{{ $c->city ?: '—' }}</td>
                            <td class="text-center">{{ $c->cases_count }}</td>
                            <td>{{ ucfirst($c->status) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No clients match your criteria.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
