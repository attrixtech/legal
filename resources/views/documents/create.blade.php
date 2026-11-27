@extends('layouts.app')

@section('title', 'Upload Legal Document')

@section('content')
<div class="mb-3">
    <a href="{{ route('documents.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Documents
    </a>
    <h1 class="page-title mt-1">Upload Legal Document</h1>
</div>

<div class="card">
    <div class="card-header">Document Meta & File</div>
    <div class="card-body">
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @csrf

            @if(request()->has('redirect_to_case'))
                <input type="hidden" name="redirect_to_case" value="1">
            @endif

            <div class="row g-3 mb-3">
                <div class="col-md-7">
                    <label class="form-label">Document Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Certified Copy of High Court Stay Order">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Document Category <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        <option value="pleading" {{ old('category') == 'pleading' ? 'selected' : '' }}>Pleading / Plaint / Written Statement</option>
                        <option value="petition" {{ old('category') == 'petition' ? 'selected' : '' }}>Writ Petition / Application</option>
                        <option value="court_order" {{ old('category') == 'court_order' ? 'selected' : '' }}>Court Order / Certified Judgment</option>
                        <option value="evidence" {{ old('category') == 'evidence' ? 'selected' : '' }}>Evidence / Exhibits / Documents</option>
                        <option value="vakalatnama" {{ old('category') == 'vakalatnama' ? 'selected' : '' }}>Vakalatnama / Memo of Appearance</option>
                        <option value="client_kyc" {{ old('category') == 'client_kyc' ? 'selected' : '' }}>Client KYC / Power of Attorney</option>
                        <option value="agreement" {{ old('category') == 'agreement' ? 'selected' : '' }}>Agreement / Deed</option>
                        <option value="affidavit" {{ old('category') == 'affidavit' ? 'selected' : '' }}>Affidavit</option>
                        <option value="misc" {{ old('category', 'misc') == 'misc' ? 'selected' : '' }}>Miscellaneous</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Link to Case</label>
                    <select name="case_id" class="form-select">
                        <option value="">None / Firm Repository</option>
                        @foreach($cases as $case)
                            <option value="{{ $case->id }}" {{ (old('case_id', $selectedCaseId) == $case->id) ? 'selected' : '' }}>
                                {{ $case->case_number }} - {{ $case->case_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Link to Client</label>
                    <select name="client_id" class="form-select">
                        <option value="">None / Auto from Case</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ (old('client_id', $selectedClientId) == $client->id) ? 'selected' : '' }}>
                                {{ $client->name }} ({{ $client->client_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Select File <span class="text-danger">*</span></label>
                <input type="file" name="document_file" class="form-control" required>
                <div class="form-text">Accepted types: PDF, Word (.doc, .docx), Excel (.xlsx, .xls, .csv), Images (.jpg, .jpeg, .png, .webp), Text, ZIP. Max file size: 25MB.</div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-9">
                    <label class="form-label">Notes / Exhibit Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Brief summary of what this document contains...">{{ old('description') }}</textarea>
                </div>
                <div class="col-md-3 d-flex align-items-center pt-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_confidential" value="1" class="form-check-input" id="is_confidential" {{ old('is_confidential') ? 'checked' : '' }}>
                        <label class="form-check-label text-dark fw-medium small" for="is_confidential">
                            Mark as Strictly Confidential
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('documents.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-upload me-1"></i> Upload Document
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
