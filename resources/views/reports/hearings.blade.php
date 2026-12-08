@extends('layouts.app')

@section('title', 'Hearings Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <a href="{{ route('reports.index') }}" class="text-secondary small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Reports Hub</a>
        <h1 class="page-title mt-1">Court Hearings Report</h1>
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
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="concluded" {{ request('status') == 'concluded' ? 'selected' : '' }}>Concluded</option>
                    <option value="adjourned" {{ request('status') == 'adjourned' ? 'selected' : '' }}>Adjourned</option>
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
                <a href="{{ route('reports.hearings') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><strong>{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</strong> &mdash; Hearings Report ({{ $hearings->count() }} records)</span>
        <span class="text-muted small">Generated: {{ date('d M Y, h:i A') }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Case #</th>
                        <th>Client</th>
                        <th>Court Room</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Next Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hearings as $h)
                        <tr>
                            <td>{{ $h->hearing_date->format('d M Y') }}</td>
                            <td class="fw-semibold">{{ $h->legalCase->case_number ?? '—' }}</td>
                            <td>{{ $h->legalCase->client->name ?? '—' }}</td>
                            <td>{{ $h->court_room ?: '—' }}</td>
                            <td>{{ $h->purpose }}</td>
                            <td>{{ ucfirst($h->status) }}</td>
                            <td>{{ $h->next_hearing_date ? $h->next_hearing_date->format('d M Y') : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No hearings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
