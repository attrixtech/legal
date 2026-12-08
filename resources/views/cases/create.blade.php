@extends('layouts.app')

@section('title', 'New Case File')

@section('content')
<div class="mb-3">
    <a href="{{ route('cases.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Cases List
    </a>
    <h1 class="page-title mt-1">Open New Case File</h1>
</div>

<div class="card">
    <div class="card-header">Case Record Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('cases.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Row 1: Case Number & Title -->
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Internal File Number (Auto)</label>
                    <input type="text" class="form-control bg-light" value="{{ $suggestedCaseNumber }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Case Title / Matter <span class="text-danger">*</span></label>
                    <input type="text" name="case_title" class="form-control" value="{{ old('case_title') }}" required placeholder="e.g. {{ \App\Support\CountryProfile::samplePerson(0) }} vs. {{ \App\Support\CountryProfile::sampleCompany(0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Client <span class="text-danger">*</span></label>
                    <select name="client_id" class="form-select" required>
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ (old('client_id', $selectedClientId) == $client->id) ? 'selected' : '' }}>
                                {{ $client->name }} ({{ $client->client_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Row 2: Court & Classification -->
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Court / Forum</label>
                    <select name="court_id" class="form-select">
                        <option value="">Select Established Court</option>
                        @foreach($courts as $court)
                            <option value="{{ $court->id }}" {{ old('court_id') == $court->id ? 'selected' : '' }}>
                                {{ $court->name }} {{ $court->bench_or_room ? "({$court->bench_or_room})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Custom / Other Court Name</label>
                    <input type="text" name="court_name" class="form-control" value="{{ old('court_name') }}" placeholder="If not in preset list...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Case Category / Branch of Law</label>
                    <select name="case_category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('case_category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Row 3: Court Registration Numbers & Judge -->
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Court Case / Suit Registration Number</label>
                    <input type="text" name="registration_number" class="form-control" value="{{ old('registration_number') }}" placeholder="e.g. CS(OS) 412/2026">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Case CNR Number</label>
                    <input type="text" name="cnr_number" class="form-control" value="{{ old('cnr_number') }}" placeholder="16-character CNR number">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Presiding Judge / Magistrate</label>
                    <input type="text" name="judge_name" class="form-control" value="{{ old('judge_name') }}" placeholder="Hon. Judge Name">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Applicable Act & Sections</label>
                    <input type="text" name="act_sections" class="form-control" value="{{ old('act_sections') }}" placeholder="e.g. NI Act Sec 138, CPC Order 39">
                </div>
            </div>

            <!-- Row 4: Parties & Opposition -->
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Plaintiff / Petitioner / Complainant</label>
                    <input type="text" name="plaintiff" class="form-control" value="{{ old('plaintiff') }}" placeholder="Party initiating claim">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Defendant / Respondent / Accused</label>
                    <input type="text" name="defendant" class="form-control" value="{{ old('defendant') }}" placeholder="Opposing party">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Opposite Party Advocate / Law Firm</label>
                    <input type="text" name="opposite_party_advocate" class="form-control" value="{{ old('opposite_party_advocate') }}" placeholder="Counsel representing opponent">
                </div>
            </div>

            <!-- Row 5: Dates, Priority, Fees & Status -->
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Filing Date</label>
                    <input type="date" name="filing_date" class="form-control" value="{{ old('filing_date', date('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Initial / Next Hearing Date</label>
                    <input type="date" name="next_hearing_date" class="form-control" value="{{ old('next_hearing_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select" required>
                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="pre_filing" {{ old('status') == 'pre_filing' ? 'selected' : '' }}>Pre-Filing</option>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="hearing" {{ old('status') == 'hearing' ? 'selected' : '' }}>Hearing</option>
                        <option value="evidence" {{ old('status') == 'evidence' ? 'selected' : '' }}>Evidence</option>
                        <option value="arguments" {{ old('status') == 'arguments' ? 'selected' : '' }}>Arguments</option>
                        <option value="order_reserved" {{ old('status') == 'order_reserved' ? 'selected' : '' }}>Order Reserved</option>
                        <option value="disposed" {{ old('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
                        <option value="appealed" {{ old('status') == 'appealed' ? 'selected' : '' }}>Appealed</option>
                        <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Agreed Professional Fee ({{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }})</label>
                    <input type="number" step="0.01" name="total_agreed_fee" class="form-control" value="{{ old('total_agreed_fee', '0.00') }}">
                </div>
            </div>

            <!-- Row 6: Description & Relief Sought -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Case Summary / Background</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Facts of the case, cause of action, and background details...">{{ old('description') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prayers / Relief Sought</label>
                    <textarea name="relief_sought" class="form-control" rows="3" placeholder="Interim injunction, damages, recovery, bail prayer, etc...">{{ old('relief_sought') }}</textarea>
                </div>
            </div>

            <!-- Row 7: Initial Document Attachments -->
            <div class="mb-4">
                <label class="form-label">Attach Initial Case Files (Plaint, Vakalatnama, Notice, Petition)</label>
                <input type="file" name="attachments[]" class="form-control" multiple>
                <div class="form-text">Supported formats: PDF, DOCX, DOC, JPG, PNG, ZIP. Maximum 20MB per file.</div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('cases.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-folder-check me-1"></i> Open Case File
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
