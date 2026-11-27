@extends('layouts.app')

@section('title', 'Practice Calendar')

@section('styles')
<style>
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        border-top: 1px solid #e2e8f0;
        border-left: 1px solid #e2e8f0;
    }
    .calendar-day-header {
        background: #f8fafc;
        padding: 8px;
        text-align: center;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        color: #64748b;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .calendar-cell {
        min-height: 110px;
        padding: 6px;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        vertical-align: top;
    }
    .calendar-cell.empty {
        background: #f8fafc;
    }
    .calendar-cell.today {
        background: #eff6ff;
    }
    .day-number {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
        display: inline-block;
    }
    .calendar-cell.today .day-number {
        background: #2563eb;
        color: #fff;
        padding: 1px 6px;
        border-radius: 999px;
    }
    .event-pill {
        display: block;
        font-size: 11px;
        padding: 2px 5px;
        margin-bottom: 3px;
        border-radius: 4px;
        text-decoration: none;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    @media (max-width: 767.98px) {
        .calendar-cell {
            min-height: 75px;
        }
    }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Practice Calendar</h1>
        <div class="text-muted small">Court hearings, client consultations, tasks, and statutory deadlines</div>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newAppointmentModal">
            <i class="bi bi-calendar-plus me-1"></i> New Appointment
        </button>
        <a href="{{ route('hearings.create') }}" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-bank me-1"></i> Schedule Hearing
        </a>
    </div>
</div>

<!-- Calendar Navigation & Legend -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center py-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('calendar.index', ['year' => $prevDate->year, 'month' => $prevDate->month]) }}" class="btn btn-sm btn-light border">
                <i class="bi bi-chevron-left"></i>
            </a>
            <h5 class="mb-0 fw-bold px-2" style="min-width: 150px; text-align: center;">
                {{ $currentDate->format('F Y') }}
            </h5>
            <a href="{{ route('calendar.index', ['year' => $nextDate->year, 'month' => $nextDate->month]) }}" class="btn btn-sm btn-light border">
                <i class="bi bi-chevron-right"></i>
            </a>
            <a href="{{ route('calendar.index') }}" class="btn btn-sm btn-outline-secondary ms-2">Today</a>
        </div>

        <div class="d-none d-md-flex align-items-center gap-3 small">
            <span><span class="badge bg-danger-subtle text-danger border border-danger-subtle me-1">&bull;</span> Court Hearing</span>
            <span><span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">&bull;</span> Appointment</span>
            <span><span class="badge bg-warning-subtle text-warning border border-warning-subtle me-1">&bull;</span> Task Deadline</span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="calendar-grid">
            <div class="calendar-day-header">Sun</div>
            <div class="calendar-day-header">Mon</div>
            <div class="calendar-day-header">Tue</div>
            <div class="calendar-day-header">Wed</div>
            <div class="calendar-day-header">Thu</div>
            <div class="calendar-day-header">Fri</div>
            <div class="calendar-day-header">Sat</div>

            @for($i = 0; $i < $startDayOfWeek; $i++)
                <div class="calendar-cell empty"></div>
            @endfor

            @for($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
                    $isToday = ($dateStr === date('Y-m-d'));
                    $dayEvents = $eventsByDate[$dateStr] ?? [];
                @endphp
                <div class="calendar-cell {{ $isToday ? 'today' : '' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="day-number">{{ $day }}</span>
                    </div>
                    @foreach($dayEvents as $ev)
                        <a href="{{ $ev['link'] }}" class="event-pill {{ $ev['badge'] }}" title="{{ $ev['time'] }} - {{ $ev['title'] }} ({{ $ev['meta'] }})">
                            <i class="bi {{ $ev['icon'] }} me-1"></i>
                            {{ $ev['title'] }}
                        </a>
                    @endforeach
                </div>
            @endfor

            @php
                $totalCells = $startDayOfWeek + $daysInMonth;
                $remainingCells = (7 - ($totalCells % 7)) % 7;
            @endphp
            @for($i = 0; $i < $remainingCells; $i++)
                <div class="calendar-cell empty"></div>
            @endfor
        </div>
    </div>
</div>

<!-- New Appointment Modal -->
<div class="modal fade" id="newAppointmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold">Schedule Client Appointment / Consultation</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Appointment Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Initial Consultation - Property Dispute">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="appointment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time" class="form-control" value="16:00">
                        </div>
                        <div class="col-3">
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time" class="form-control" value="17:00">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="consultation">Consultation</option>
                                <option value="case_discussion">Case Discussion</option>
                                <option value="court_prep">Witness / Court Prep</option>
                                <option value="general_meeting">General Meeting</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="Law Chamber / Office">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Client Name (if walk-in / new)</label>
                        <input type="text" name="client_name" class="form-control" placeholder="Visitor / Client Name">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-primary">Save Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
