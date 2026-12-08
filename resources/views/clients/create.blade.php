@extends('layouts.app')

@section('title', 'Register New Client')

@section('content')
<div class="mb-3">
    <a href="{{ route('clients.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Clients List
    </a>
    <h1 class="page-title mt-1">Register New Client</h1>
</div>

<div class="card">
    <div class="card-header">Client Onboarding Form</div>
    <div class="card-body">
        <form method="POST" action="{{ route('clients.store') }}">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Client Code (Auto)</label>
                    <input type="text" class="form-control bg-light" value="{{ $clientCode }}" readonly>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Client Full Name / Entity Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Rajesh Kumar Sharma">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Client Type <span class="text-danger">*</span></label>
                    <select name="client_type" class="form-select" required>
                        <option value="individual" {{ old('client_type') == 'individual' ? 'selected' : '' }}>Individual</option>
                        <option value="corporate" {{ old('client_type') == 'corporate' ? 'selected' : '' }}>Corporate / Company</option>
                        <option value="organization" {{ old('client_type') == 'organization' ? 'selected' : '' }}>NGO / Trust / Organization</option>
                        <option value="government" {{ old('client_type') == 'government' ? 'selected' : '' }}>Government Department</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Primary Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required placeholder="{{ \App\Support\CountryProfile::phone() }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Alternate Phone / WhatsApp</label>
                    <input type="text" name="alternate_phone" class="form-control" value="{{ old('alternate_phone') }}" placeholder="{{ \App\Support\CountryProfile::samplePhone(1) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="client@example.com">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Company / Firm Name (if corporate)</label>
                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" placeholder="e.g. Apex Infra Pvt Ltd">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ \App\Support\CountryProfile::taxIdLabel() }} / Tax ID Number</label>
                    <input type="text" name="tax_id" class="form-control" value="{{ old('tax_id') }}" placeholder="e.g. {{ \App\Support\CountryProfile::sampleTaxId(0) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Emergency / Secondary Contact</label>
                    <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact') }}" placeholder="e.g. Spouse / Sibling Phone">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Residential / Office Address</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Full street address...">{{ old('address') }}</textarea>
                </div>
                <div class="col-md-2">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="City">
                </div>
                <div class="col-md-2">
                    <label class="form-label">State</label>
                    <input type="text" name="state" class="form-control" value="{{ old('state') }}" placeholder="State">
                </div>
                <div class="col-md-2">
                    <label class="form-label">PIN / Postal Code</label>
                    <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code') }}" placeholder="PIN Code">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-9">
                    <label class="form-label">Confidential Advocate Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Internal remarks regarding client background, dispute summary, or references...">{{ old('notes') }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active Client</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive Client</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('clients.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-check2 me-1"></i> Save Client Record
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
