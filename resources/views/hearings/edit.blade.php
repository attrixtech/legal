@extends('layouts.app')

@section('title', 'Update Hearing Proceedings')

@section('content')
<div class="mb-3">
    <a href="{{ route('hearings.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Hearings
    </a>
    <h1 class="page-title mt-1">Update Hearing Proceedings: {{ $hearing->legalCase->case_number ?? '' }}</h1>
</div>

<div class="card">
    <div class="card-header">Record Proceedings & Future Date</div>
    <div class="card-body">
        <form method="POST" action="{{ route('hearings.update', $hearing->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Case</label>
                    <input type="text" class="form-control bg-light" value="{{ $hearing->legalCase ? $hearing->legalCase->case_number . ' - ' . $hearing->legalCase->case_title : 'N/A' }}" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Hearing Date <span class="text-danger">*</span></label>
                    <input type="date" name="hearing_date" class="form-control" value="{{ old('hearing_date', $hearing->hearing_date->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Hearing Time</label>
                    <input type="time" name="hearing_time" class="form-control" value="{{ old('hearing_time', $hearing->hearing_time) }}">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Court Room</label>
                    <input type="text" name="court_room" class="form-control" value="{{ old('court_room', $hearing->court_room) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Presiding Judge</label>
                    <input type="text" name="judge_name" class="form-control" value="{{ old('judge_name', $hearing->judge_name) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Appearing Counsel / Advocate</label>
                    <input type="text" name="attended_by" class="form-control" value="{{ old('attended_by', $hearing->attended_by) }}">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="form-label">Purpose of Listing <span class="text-danger">*</span></label>
                    <input type="text" name="purpose" class="form-control" value="{{ old('purpose', $hearing->purpose) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hearing Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="scheduled" {{ old('status', $hearing->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="concluded" {{ old('status', $hearing->status) == 'concluded' ? 'selected' : '' }}>Concluded</option>
                        <option value="adjourned" {{ old('status', $hearing->status) == 'adjourned' ? 'selected' : '' }}>Adjourned</option>
                        <option value="passed_over" {{ old('status', $hearing->status) == 'passed_over' ? 'selected' : '' }}>Passed Over</option>
                        <option value="cancelled" {{ old('status', $hearing->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Proceedings Summary</label>
                    <textarea name="summary_of_proceedings" class="form-control" rows="4" placeholder="What transpired before the bench...">{{ old('summary_of_proceedings', $hearing->summary_of_proceedings) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Judicial Orders Passed</label>
                    <textarea name="order_details" class="form-control" rows="4" placeholder="Specific order or directions recorded by the court...">{{ old('order_details', $hearing->order_details) }}</textarea>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Next Hearing Date</label>
                    <input type="date" name="next_hearing_date" class="form-control" value="{{ old('next_hearing_date', $hearing->next_hearing_date ? $hearing->next_hearing_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Purpose of Next Listing</label>
                    <input type="text" name="next_hearing_purpose" class="form-control" value="{{ old('next_hearing_purpose', $hearing->next_hearing_purpose) }}">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('hearings.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-check2 me-1"></i> Update Hearing Record
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
