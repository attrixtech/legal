@extends('layouts.app')

@section('title', 'Court Hearings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Court Hearings & Daily Cause List</h1>
        <div class="text-muted small">Schedule court appearances, record proceedings, judge notes, and future listings</div>
    </div>
    <a href="{{ route('hearings.create') }}" class="btn btn-sm btn-danger">
        <i class="bi bi-calendar-plus me-1"></i> Schedule Hearing
    </a>
</div>

<!-- Tabs Bar -->
<div class="card mb-3">
    <div class="card-header p-2 bg-light">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link py-1 px-3 {{ $tab === 'today' ? 'active' : '' }}" href="{{ route('hearings.index', ['tab' => 'today']) }}">
                    <i class="bi bi-calendar-event me-1"></i> Today's Listings
                    @if($todayCount > 0)
                        <span class="badge bg-danger ms-1">{{ $todayCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-1 px-3 {{ $tab === 'upcoming' ? 'active' : '' }}" href="{{ route('hearings.index', ['tab' => 'upcoming']) }}">
                    <i class="bi bi-calendar-week me-1"></i> Upcoming ({{ $upcomingCount }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-1 px-3 {{ $tab === 'all' ? 'active' : '' }}" href="{{ route('hearings.index', ['tab' => 'all']) }}">
                    <i class="bi bi-calendar3 me-1"></i> All Hearings
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-1 px-3 {{ $tab === 'past' ? 'active' : '' }}" href="{{ route('hearings.index', ['tab' => 'past']) }}">
                    <i class="bi bi-clock-history me-1"></i> Past Hearings
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-2 border-top">
        <form method="GET" action="{{ route('hearings.index') }}" class="row g-2 align-items-center">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search case #, purpose, court room, judge..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted small">From</span>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted small">To</span>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                @if(request()->anyFilled(['search', 'date_from', 'date_to']))
                    <a href="{{ route('hearings.index', ['tab' => $tab]) }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Hearings Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Case Number & Title</th>
                        <th>Client</th>
                        <th>Court & Room</th>
                        <th>Purpose of Listing</th>
                        <th>Next Hearing</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hearings as $hearing)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $hearing->hearing_date->format('d M Y') }}</div>
                                <div class="text-muted small">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $hearing->hearing_time ? \Carbon\Carbon::parse($hearing->hearing_time)->format('h:i A') : 'Court Hours' }}
                                </div>
                            </td>
                            <td>
                                @if($hearing->legalCase)
                                    <a href="{{ route('cases.show', $hearing->legalCase->id) }}" class="fw-semibold text-primary text-decoration-none">
                                        {{ $hearing->legalCase->case_number }}
                                    </a>
                                    <div class="text-muted small text-truncate" style="max-width: 220px;">
                                        {{ $hearing->legalCase->case_title }}
                                    </div>
                                @else
                                    <span class="text-muted">Unlinked</span>
                                @endif
                            </td>
                            <td>
                                @if($hearing->legalCase && $hearing->legalCase->client)
                                    <a href="{{ route('clients.show', $hearing->legalCase->client->id) }}" class="text-dark text-decoration-none">
                                        {{ $hearing->legalCase->client->name }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $hearing->court_room ?: ($hearing->legalCase ? $hearing->legalCase->effective_court_name : 'N/A') }}</div>
                                @if($hearing->judge_name)
                                    <small class="text-muted">Hon. {{ $hearing->judge_name }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">{{ $hearing->purpose }}</span>
                                @if($hearing->attended_by)
                                    <div class="text-muted small" style="font-size: 11px;">Adv: {{ $hearing->attended_by }}</div>
                                @endif
                            </td>
                            <td>
                                @if($hearing->next_hearing_date)
                                    <span class="badge bg-danger-subtle text-danger fw-semibold">
                                        {{ $hearing->next_hearing_date->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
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
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('hearings.edit', $hearing->id) }}" class="btn btn-outline-secondary py-1 px-2" title="Record Proceedings & Set Next Date">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('hearings.destroy', $hearing->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove hearing record?')">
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
                            <td colspan="8" class="text-center py-4 text-muted">
                                No hearings found in this view.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($hearings->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $hearings->links() }}
        </div>
    @endif
</div>
@endsection
