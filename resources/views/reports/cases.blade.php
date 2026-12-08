@extends('layouts.app')

@section('title', 'Cases Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <a href="{{ route('reports.index') }}" class="text-secondary small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Reports Hub</a>
        <h1 class="page-title mt-1">Cases Register Report</h1>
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

<!-- Filters -->
<div class="card mb-3 no-print">
    <div class="card-body p-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="hearing" {{ request('status') == 'hearing' ? 'selected' : '' }}>Hearing</option>
                    <option value="disposed" {{ request('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" title="Filing From">
            </div>
            <div class="col-6 col-md-3">
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" title="Filing To">
            </div>
            <div class="col-6 col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Apply Filter</button>
                <a href="{{ route('reports.cases') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Report Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><strong>{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</strong> &mdash; Cases Report ({{ $cases->count() }} records)</span>
        <span class="text-muted small">Generated: {{ date('d M Y, h:i A') }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Case #</th>
                        <th>Title</th>
                        <th>Client</th>
                        <th>Category</th>
                        <th>Court</th>
                        <th>Filing Date</th>
                        <th>Next Hearing</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $c)
                        <tr>
                            <td class="fw-semibold">{{ $c->case_number }}</td>
                            <td>{{ $c->case_title }}</td>
                            <td>{{ $c->client->name ?? '—' }}</td>
                            <td>{{ $c->category->name ?? 'General' }}</td>
                            <td>{{ $c->effective_court_name }}</td>
                            <td>{{ $c->filing_date ? $c->filing_date->format('d M Y') : '—' }}</td>
                            <td>{{ $c->next_hearing_date ? $c->next_hearing_date->format('d M Y') : '—' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $c->status)) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No cases match the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
