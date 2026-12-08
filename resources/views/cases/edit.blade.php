@extends('layouts.app')

@section('title', 'Edit Case - ' . $case->case_number)

@section('content')
<div class="mb-3">
    <a href="{{ route('cases.show', $case->id) }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Case File
    </a>
    <h1 class="page-title mt-1">Edit Case: {{ $case->case_number }}</h1>
</div>

<div class="card">
    <div class="card-header">Modify Case Particulars</div>
    <div class="card-body">
        <form method="POST" action="{{ route('cases.update', $case->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Internal File Number</label>
                    <input type="text" class="form-control bg-light" value="{{ $case->case_number }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Case Title / Matter <span class="text-danger">*</span></label>
                    <input type="text" name="case_title" class="form-control" value="{{ old('case_title', $case->case_title) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Client <span class="text-danger">*</span></label>
                    <select name="client_id" class="form-select" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $case->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }} ({{ $client->client_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Court / Forum</label>
                    <select name="court_id" class="form-select">
                        <option value="">Select Established Court</option>
                        @foreach($courts as $court)
                            <option value="{{ $court->id }}" {{ old('court_id', $case->court_id) == $court->id ? 'selected' : '' }}>
                                {{ $court->name }} {{ $court->bench_or_room ? "({$court->bench_or_room})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Custom Court Name</label>
                    <input type="text" name="court_name" class="form-control" value="{{ old('court_name', $case->court_name) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Case Category</label>
                    <select name="case_category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('case_category_id', $case->case_category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Court Registration Number</label>
                    <input type="text" name="registration_number" class="form-control" value="{{ old('registration_number', $case->registration_number) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Case CNR Number</label>
                    <input type="text" name="cnr_number" class="form-control" value="{{ old('cnr_number', $case->cnr_number) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Presiding Judge</label>
                    <input type="text" name="judge_name" class="form-control" value="{{ old('judge_name', $case->judge_name) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Act & Sections</label>
                    <input type="text" name="act_sections" class="form-control" value="{{ old('act_sections', $case->act_sections) }}">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Plaintiff / Petitioner</label>
                    <input type="text" name="plaintiff" class="form-control" value="{{ old('plaintiff', $case->plaintiff) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Defendant / Respondent</label>
                    <input type="text" name="defendant" class="form-control" value="{{ old('defendant', $case->defendant) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Opposite Party Advocate</label>
                    <input type="text" name="opposite_party_advocate" class="form-control" value="{{ old('opposite_party_advocate', $case->opposite_party_advocate) }}">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Filing Date</label>
                    <input type="date" name="filing_date" class="form-control" value="{{ old('filing_date', $case->filing_date ? $case->filing_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Next Hearing Date</label>
                    <input type="date" name="next_hearing_date" class="form-control" value="{{ old('next_hearing_date', $case->next_hearing_date ? $case->next_hearing_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select" required>
                        <option value="low" {{ old('priority', $case->priority) == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', $case->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority', $case->priority) == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ old('priority', $case->priority) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="pre_filing" {{ old('status', $case->status) == 'pre_filing' ? 'selected' : '' }}>Pre-Filing</option>
                        <option value="active" {{ old('status', $case->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="hearing" {{ old('status', $case->status) == 'hearing' ? 'selected' : '' }}>Hearing</option>
                        <option value="evidence" {{ old('status', $case->status) == 'evidence' ? 'selected' : '' }}>Evidence</option>
                        <option value="arguments" {{ old('status', $case->status) == 'arguments' ? 'selected' : '' }}>Arguments</option>
                        <option value="order_reserved" {{ old('status', $case->status) == 'order_reserved' ? 'selected' : '' }}>Order Reserved</option>
                        <option value="disposed" {{ old('status', $case->status) == 'disposed' ? 'selected' : '' }}>Disposed</option>
                        <option value="appealed" {{ old('status', $case->status) == 'appealed' ? 'selected' : '' }}>Appealed</option>
                        <option value="closed" {{ old('status', $case->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Agreed Fee ({{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }})</label>
                    <input type="number" step="0.01" name="total_agreed_fee" class="form-control" value="{{ old('total_agreed_fee', $case->total_agreed_fee) }}">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Case Summary / Background</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $case->description) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prayers / Relief Sought</label>
                    <textarea name="relief_sought" class="form-control" rows="3">{{ old('relief_sought', $case->relief_sought) }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('cases.show', $case->id) }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-check2 me-1"></i> Update Case Details
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
