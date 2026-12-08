@extends('layouts.app')

@section('title', 'Generate Fee Invoice')

@section('content')
<div class="mb-3">
    <a href="{{ route('invoices.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Invoices
    </a>
    <h1 class="page-title mt-1">Generate Fee Invoice</h1>
</div>

<div class="card">
    <div class="card-header">Fee Billing Invoice Particulars</div>
    <div class="card-body">
        <form method="POST" action="{{ route('invoices.store') }}" id="invoiceForm">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Invoice Number (Auto)</label>
                    <input type="text" class="form-control bg-light" value="{{ $suggestedNumber }}" readonly>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Client <span class="text-danger">*</span></label>
                    <select name="client_id" class="form-select" required>
                        <option value="">Select Client</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ (old('client_id', $selectedClientId) == $c->id) ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->client_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Associated Case (Optional)</label>
                    <select name="case_id" class="form-select">
                        <option value="">None / Retainer / Consultation</option>
                        @foreach($cases as $case)
                            <option value="{{ $case->id }}" {{ (old('case_id', $selectedCaseId) == $case->id) ? 'selected' : '' }}>
                                {{ $case->case_number }} - {{ $case->case_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="form-label">Fee Description / Subject <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Legal Retainer for Q1 2026 / Appearance & Drafting Charges">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fee Type <span class="text-danger">*</span></label>
                    <select name="fee_type" class="form-select" required>
                        <option value="professional_fee" {{ old('fee_type') == 'professional_fee' ? 'selected' : '' }}>Professional Legal Fee</option>
                        <option value="consultation" {{ old('fee_type') == 'consultation' ? 'selected' : '' }}>Legal Consultation Charges</option>
                        <option value="retainer" {{ old('fee_type') == 'retainer' ? 'selected' : '' }}>Retainer Fee</option>
                        <option value="drafting" {{ old('fee_type') == 'drafting' ? 'selected' : '' }}>Pleading / Agreement Drafting</option>
                        <option value="appearance" {{ old('fee_type') == 'appearance' ? 'selected' : '' }}>Court Appearance Hearing Fee</option>
                        <option value="court_fee" {{ old('fee_type') == 'court_fee' ? 'selected' : '' }}>Court & Process Fees</option>
                        <option value="misc" {{ old('fee_type') == 'misc' ? 'selected' : '' }}>Miscellaneous Professional Services</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Subtotal Amount ({{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="subtotal" id="subtotal" class="form-control" value="{{ old('subtotal', '0.00') }}" required oninput="calculateTotal()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ \App\Support\CountryProfile::taxLabel() }} (%)</label>
                    <input type="number" step="0.01" name="tax_percentage" id="tax_percentage" class="form-control" value="{{ old('tax_percentage', '0.00') }}" oninput="calculateTotal()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Discount Amount ({{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }})</label>
                    <input type="number" step="0.01" name="discount_amount" id="discount_amount" class="form-control" value="{{ old('discount_amount', '0.00') }}" oninput="calculateTotal()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Calculated Net Total</label>
                    <input type="text" id="calculated_total" class="form-control bg-light fw-bold text-primary" readonly value="{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}0.00">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                    <input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Payment Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date', date('Y-m-d', strtotime('+15 days'))) }}">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Invoice Notes / Bank Account Details for Client</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Bank details, UPI ID, terms of payment...">{{ old('notes') }}</textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-receipt me-1"></i> Generate Invoice
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function calculateTotal() {
        const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
        const taxRate = parseFloat(document.getElementById('tax_percentage').value) || 0;
        const discount = parseFloat(document.getElementById('discount_amount').value) || 0;

        const tax = (subtotal * taxRate) / 100;
        const total = Math.max(0, (subtotal + tax) - discount);

        const symbol = "{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}";
        document.getElementById('calculated_total').value = symbol + total.toFixed(2);
    }
    calculateTotal();
</script>
@endsection
