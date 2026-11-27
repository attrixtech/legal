@extends('layouts.app')

@section('title', 'Schedule Court Hearing')

@section('content')
<div class="mb-3">
    <a href="{{ route('hearings.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Hearings
    </a>
    <h1 class="page-title mt-1">Schedule Court Hearing</h1>
</div>

<div class="card">
    <div class="card-header">Hearing Listing Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('hearings.store') }}">
            @csrf

            @if(request()->has('redirect_to_case'))
                <input type="hidden" name="redirect_to_case" value="1">
            @endif

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Associated Case <span class="text-danger">*</span></label>
                    <select name="case_id" class="form-select" required>
                        <option value="">Select Case</option>
                        @foreach($cases as $case)
                            <option value="{{ $case->id }}" {{ (old('case_id', $selectedCaseId) == $case->id) ? 'selected' : '' }}>
                                {{ $case->case_number }} - {{ $case->case_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Hearing Date <span class="text-danger">*</span></label>
                    <input type="date" name="hearing_date" class="form-control" value="{{ old('hearing_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Hearing Time / Session</label>
                    <input type="time" name="hearing_time" class="form-control" value="{{ old('hearing_time', '10:30') }}">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Court Room / Bench</label>
                    <input type="text" name="court_room" class="form-control" value="{{ old('court_room', $prefillCase ? $prefillCase->effective_court_name : '') }}" placeholder="e.g. Court Room No. 4, First Floor">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Presiding Judge</label>
                    <input type="text" name="judge_name" class="form-control" value="{{ old('judge_name', $prefillCase ? $prefillCase->judge_name : '') }}" placeholder="Hon. Judge / Bench">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Appearing Counsel / Advocate</label>
                    <input type="text" name="attended_by" class="form-control" value="{{ old('attended_by', auth()->user()->name) }}" placeholder="Advocate attending court">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="form-label">Purpose of Listing <span class="text-danger">*</span></label>
                    <input type="text" name="purpose" class="form-control" value="{{ old('purpose') }}" required placeholder="e.g. Framing of Issues / Cross-Examination of PW-1 / Final Arguments / Interim Relief Hearing">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Listing Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="scheduled" {{ old('status', 'scheduled') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="concluded" {{ old('status') == 'concluded' ? 'selected' : '' }}>Concluded</option>
                        <option value="adjourned" {{ old('status') == 'adjourned' ? 'selected' : '' }}>Adjourned</option>
                        <option value="passed_over" {{ old('status') == 'passed_over' ? 'selected' : '' }}>Passed Over</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Proceedings Summary (if already held)</label>
                    <textarea name="summary_of_proceedings" class="form-control" rows="3" placeholder="Summary of arguments raised, documents filed, witness presence...">{{ old('summary_of_proceedings') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Judicial Orders Passed</label>
                    <textarea name="order_details" class="form-control" rows="3" placeholder="Notice issued, stay granted, conditional bail, cost imposed, direction to file counter affidavit...">{{ old('order_details') }}</textarea>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Next Hearing Date (if adjourned/re-listed)</label>
                    <input type="date" name="next_hearing_date" class="form-control" value="{{ old('next_hearing_date') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Purpose of Next Listing</label>
                    <input type="text" name="next_hearing_purpose" class="form-control" value="{{ old('next_hearing_purpose') }}" placeholder="e.g. For filing of written statement / rejoinder">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('hearings.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-danger px-3">
                    <i class="bi bi-calendar-check me-1"></i> Save Hearing Schedule
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
