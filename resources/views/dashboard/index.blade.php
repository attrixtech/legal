@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Advocate Practice Overview</h1>
        <div class="text-muted small">Real-time status of hearings, pending case matters, and financial summaries</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('hearings.create') }}" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-calendar-plus me-1"></i> Schedule Hearing
        </a>
        <a href="{{ route('cases.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Case File
        </a>
    </div>
</div>

<!-- Primary Stats Grid -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-primary-subtle text-primary">
                <i class="bi bi-folder2-open"></i>
            </div>
            <div>
                <div class="stat-label">Active Cases</div>
                <div class="stat-value">{{ number_format($activeCases) }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-danger-subtle text-danger">
                <i class="bi bi-bank"></i>
            </div>
            <div>
                <div class="stat-label">Today's Hearings</div>
                <div class="stat-value">{{ number_format($todayHearings->count()) }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-warning-subtle text-warning">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <div class="stat-label">Upcoming (7 Days)</div>
                <div class="stat-value">{{ number_format($upcomingHearings->count()) }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-success-subtle text-success">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div>
                <div class="stat-label">Month Collections</div>
                <div class="stat-value">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($monthCollections, 0) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Second Row: Hearings Today & Upcoming -->
<div class="row g-3 mb-4">
    <!-- Today's Court Schedule -->
    <div class="col-12 col-xl-7">
        <div class="card h-100 mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event text-danger me-2"></i> Today's Court Hearings</span>
                <span class="badge bg-danger">{{ $todayHearings->count() }} Scheduled</span>
            </div>
            <div class="card-body p-0">
                @if($todayHearings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Case & Client</th>
                                    <th>Court / Room</th>
                                    <th>Purpose</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayHearings as $hearing)
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $hearing->hearing_time ? \Carbon\Carbon::parse($hearing->hearing_time)->format('h:i A') : 'Morning' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($hearing->legalCase)
                                                <a href="{{ route('cases.show', $hearing->legalCase->id) }}" class="fw-semibold text-primary text-decoration-none">
                                                    {{ $hearing->legalCase->case_number }}
                                                </a>
                                                <div class="text-muted small text-truncate" style="max-width: 200px;">
                                                    {{ $hearing->legalCase->case_title }}
                                                </div>
                                            @else
                                                <span class="text-muted">Unlinked</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>{{ $hearing->court_room ?: ($hearing->legalCase && $hearing->legalCase->court ? $hearing->legalCase->court->name : 'N/A') }}</div>
                                            @if($hearing->judge_name)
                                                <small class="text-muted">Hon. {{ $hearing->judge_name }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary">{{ $hearing->purpose }}</span>
                                        </td>
                                        <td>
                                            @if($hearing->status === 'scheduled')
                                                <span class="badge bg-warning-subtle text-warning">Scheduled</span>
                                            @elseif($hearing->status === 'concluded')
                                                <span class="badge bg-success-subtle text-success">Concluded</span>
                                            @elseif($hearing->status === 'adjourned')
                                                <span class="badge bg-info-subtle text-info">Adjourned</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($hearing->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('hearings.edit', $hearing->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Update Proceedings">
                                                <i class="bi bi-pencil-square"></i> Update
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-check fs-2 text-success mb-2 d-block"></i>
                        <p class="mb-1">No court hearings listed for today.</p>
                        <small class="text-secondary">Enjoy courtroom-free research time or schedule a new hearing.</small>
                    </div>
                @endif
            </div>
            <div class="card-footer bg-white border-top text-end py-2">
                <a href="{{ route('hearings.index', ['tab' => 'today']) }}" class="small text-decoration-none fw-semibold">View All Hearings &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Upcoming Hearings (Next 7 Days) -->
    <div class="col-12 col-xl-5">
        <div class="card h-100 mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar3 text-warning me-2"></i> Upcoming Hearings (7 Days)</span>
                <a href="{{ route('hearings.index', ['tab' => 'upcoming']) }}" class="small text-decoration-none">View All</a>
            </div>
            <div class="card-body p-0">
                @if($upcomingHearings->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($upcomingHearings as $uh)
                            <div class="list-group-item py-2 px-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="badge bg-danger-subtle text-danger mb-1">
                                            {{ $uh->hearing_date->format('d M, D') }}
                                            @if($uh->hearing_time)
                                                &bull; {{ \Carbon\Carbon::parse($uh->hearing_time)->format('h:i A') }}
                                            @endif
                                        </span>
                                        <div class="fw-semibold">
                                            @if($uh->legalCase)
                                                <a href="{{ route('cases.show', $uh->legalCase->id) }}" class="text-dark text-decoration-none">
                                                    {{ $uh->legalCase->case_number }}
                                                </a>
                                                <span class="text-muted small fw-normal ms-1">({{ $uh->legalCase->client->name ?? 'Client' }})</span>
                                            @endif
                                        </div>
                                        <div class="text-secondary small">
                                            <i class="bi bi-pin-angle me-1"></i> {{ $uh->purpose }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <a href="{{ route('cases.show', $uh->case_id) }}" class="btn btn-sm btn-light border py-1 px-2">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check2-all fs-3 text-muted mb-1 d-block"></i>
                        No hearings scheduled for the next 7 days.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Third Row: Financial Summary & Pending Payments -->
<div class="row g-3 mb-4">
    <!-- Monthly Financial Performance Summary -->
    <div class="col-12 col-xl-7">
        <div class="card mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-line text-primary me-2"></i> Monthly Financial Performance (Last 6 Months)</span>
                <span class="text-muted small">Currency: {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-end">Collections (Inflow)</th>
                                <th class="text-end">Expenses (Outflow)</th>
                                <th class="text-end">Net Practice Income</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyTrend as $trend)
                                <tr>
                                    <td class="fw-semibold">{{ $trend['month'] }}</td>
                                    <td class="text-end text-success fw-semibold">
                                        {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($trend['income'], 2) }}
                                    </td>
                                    <td class="text-end text-danger">
                                        {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($trend['expense'], 2) }}
                                    </td>
                                    <td class="text-end {{ $trend['profit'] >= 0 ? 'text-primary' : 'text-danger' }} fw-bold">
                                        {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($trend['profit'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between align-items-center py-2">
                <span class="text-muted small">Total Pending Fees to Recover: <strong class="text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($totalPendingBalance, 2) }}</strong></span>
                <a href="{{ route('reports.profit') }}" class="small fw-semibold text-decoration-none">Full Income & Profit Report &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Pending Invoices / Outstanding Balances -->
    <div class="col-12 col-xl-5">
        <div class="card mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history text-danger me-2"></i> Overdue & Pending Invoices</span>
                <a href="{{ route('invoices.index', ['status' => 'unpaid']) }}" class="small text-decoration-none">View All</a>
            </div>
            <div class="card-body p-0">
                @if($pendingPayments->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($pendingPayments as $inv)
                            <div class="list-group-item py-2 px-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold">
                                            <a href="{{ route('invoices.show', $inv->id) }}" class="text-dark text-decoration-none">
                                                {{ $inv->invoice_number }}
                                            </a>
                                            <span class="badge bg-warning-subtle text-warning ms-1">
                                                {{ ucfirst(str_replace('_', ' ', $inv->status)) }}
                                            </span>
                                        </div>
                                        <div class="text-secondary small">{{ $inv->client->name ?? 'Client' }} &bull; {{ $inv->title }}</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($inv->balance_amount, 2) }}</div>
                                        <a href="{{ route('payments.create', ['invoice_id' => $inv->id]) }}" class="btn btn-sm btn-outline-success py-0 px-2 mt-1" style="font-size: 11px;">
                                            <i class="bi bi-cash"></i> Collect
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle fs-3 text-success mb-1 d-block"></i>
                        No pending unpaid invoices! All billing is up-to-date.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Fourth Row: Tasks & Recent Activities -->
<div class="row g-3">
    <!-- Pending Tasks & Deadlines -->
    <div class="col-12 col-lg-6">
        <div class="card mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-check2-square text-success me-2"></i> Pending Tasks & Deadlines</span>
                <a href="{{ route('tasks.index') }}" class="small text-decoration-none">Manage Tasks</a>
            </div>
            <div class="card-body p-0">
                @if($pendingTasks->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($pendingTasks as $task)
                            <div class="list-group-item py-2 px-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-link p-0 text-secondary" title="Mark Completed">
                                            <i class="bi bi-square fs-6"></i>
                                        </button>
                                    </form>
                                    <div>
                                        <div class="fw-semibold {{ $task->isOverdue() ? 'text-danger' : 'text-dark' }}">
                                            {{ $task->title }}
                                        </div>
                                        <div class="text-muted small">
                                            Due: {{ $task->due_date->format('d M Y') }}
                                            @if($task->legalCase)
                                                &bull; {{ $task->legalCase->case_number }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    @if($task->priority === 'urgent')
                                        <span class="badge bg-danger">Urgent</span>
                                    @elseif($task->priority === 'high')
                                        <span class="badge bg-warning text-dark">High</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($task->priority) }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-all fs-3 text-muted mb-1 d-block"></i>
                        No pending tasks. Everything completed!
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent System Activity Logs -->
    <div class="col-12 col-lg-6">
        <div class="card mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity text-info me-2"></i> Recent Case & Financial Activity</span>
            </div>
            <div class="card-body p-0">
                @if($recentActivities->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentActivities as $act)
                            <div class="list-group-item py-2 px-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="text-dark fw-medium small">{{ $act->description }}</div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            <i class="bi bi-person me-1"></i> {{ $act->user->name ?? 'System' }}
                                        </div>
                                    </div>
                                    <div class="text-muted text-nowrap" style="font-size: 11px;">
                                        {{ $act->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        No activity recorded yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
