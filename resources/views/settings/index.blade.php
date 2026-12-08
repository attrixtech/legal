@extends('layouts.app')

@section('title', 'Practice Settings')

@section('content')
<div class="mb-3">
    <h1 class="page-title">Settings & Configuration</h1>
    <div class="text-muted small">Manage law firm details, advocate enrollment, receipt configuration, and account security</div>
</div>

<div class="row g-3">
    <!-- Left Column: Firm & Billing Settings -->
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-building me-2 text-primary"></i> Law Firm & Receipt Configuration</div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.firm') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Advocate Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="advocate_name" class="form-control" value="{{ old('advocate_name', $settings['advocate_name'] ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Chamber / Law Firm Name <span class="text-danger">*</span></label>
                            <input type="text" name="firm_name" class="form-control" value="{{ old('firm_name', $settings['firm_name'] ?? config('branding.name')) }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Bar Council Enrollment Number</label>
                            <input type="text" name="enrollment_number" class="form-control" value="{{ old('enrollment_number', $settings['enrollment_number'] ?? '') }}" placeholder="e.g. D/1234/2015">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Office Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings['phone'] ?? '') }}">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Official Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $settings['email'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Website</label>
                            <input type="text" name="website" class="form-control" value="{{ old('website', $settings['website'] ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Office / Chamber Address</label>
                        <textarea name="office_address" class="form-control" rows="2">{{ old('office_address', $settings['office_address'] ?? '') }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $settings['city'] ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $settings['state'] ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Postal Code</label>
                            <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $settings['postal_code'] ?? '') }}">
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Currency Symbol <span class="text-danger">*</span></label>
                            <input type="text" name="currency_symbol" class="form-control" value="{{ old('currency_symbol', $settings['currency_symbol'] ?? \App\Support\CountryProfile::currencySymbol()) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Currency Code <span class="text-danger">*</span></label>
                            <input type="text" name="currency_code" class="form-control" value="{{ old('currency_code', $settings['currency_code'] ?? \App\Support\CountryProfile::currencyCode()) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Invoice Prefix <span class="text-danger">*</span></label>
                            <input type="text" name="invoice_prefix" class="form-control" value="{{ old('invoice_prefix', $settings['invoice_prefix'] ?? 'INV') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Receipt Prefix <span class="text-danger">*</span></label>
                            <input type="text" name="receipt_prefix" class="form-control" value="{{ old('receipt_prefix', $settings['receipt_prefix'] ?? 'REC') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Invoice & Receipt Footer Note</label>
                        <textarea name="receipt_footer_note" class="form-control" rows="2">{{ old('receipt_footer_note', $settings['receipt_footer_note'] ?? 'Thank you for your trust.') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Firm Logo (Optional)</label>
                        <input type="file" name="logo" class="form-control">
                        @if(!empty($settings['firm_logo']))
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $settings['firm_logo']) }}" alt="Firm Logo" style="max-height: 50px;" class="border rounded p-1">
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-sm btn-primary px-3">
                        <i class="bi bi-check2 me-1"></i> Save Firm & Billing Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: User Profile & Password -->
    <div class="col-12 col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-person-badge me-2 text-info"></i> Personal Profile</div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.profile') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Login Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Designation</label>
                            <input type="text" name="designation" class="form-control" value="{{ old('designation', $user->designation) }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                        Update Personal Profile
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-shield-lock me-2 text-danger"></i> Change Password</div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.password') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Current Password <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                    </div>
                    <button type="submit" class="btn btn-sm btn-danger">
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
