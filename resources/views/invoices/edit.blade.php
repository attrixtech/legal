@extends('layouts.app')

@section('title', 'Edit Invoice ' . $invoice->invoice_number)

@section('content')
<div class="mb-3">
    <a href="{{ route('invoices.show', $invoice->id) }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Invoice
    </a>
    <h1 class="page-title mt-1">Edit Invoice: {{ $invoice->invoice_number }}</h1>
</div>

<div class="card">
    <div class="card-header">Update Invoice Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('invoices.update', $invoice->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Invoice Number</label>
                    <input type="text" class="form-control bg-light" value="{{ $invoice->invoice_number }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Client</label>
                    <input type="text" class="form-control bg-light" value="{{ $invoice->client->name ?? 'Client' }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fee Type <span class="text-danger">*</span></label>
                    <select name="fee_type" class="form-select" required>
                        <option value="professional_fee" {{ old('fee_type', $invoice->fee_type) == 'professional_fee' ? 'selected' : '' }}>Professional Legal Fee</option>
                        <option value="consultation" {{ old('fee_type', $invoice->fee_type) == 'consultation' ? 'selected' : '' }}>Legal Consultation Charges</option>
                        <option value="retainer" {{ old('fee_type', $invoice->fee_type) == 'retainer' ? 'selected' : '' }}>Retainer Fee</option>
                        <option value="drafting" {{ old('fee_type', $invoice->fee_type) == 'drafting' ? 'selected' : '' }}>Pleading / Agreement Drafting</option>
                        <option value="appearance" {{ old('fee_type', $invoice->fee_type) == 'appearance' ? 'selected' : '' }}>Court Appearance Hearing Fee</option>
                        <option value="court_fee" {{ old('fee_type', $invoice->fee_type) == 'court_fee' ? 'selected' : '' }}>Court & Process Fees</option>
                        <option value="misc" {{ old('fee_type', $invoice->fee_type) == 'misc' ? 'selected' : '' }}>Miscellaneous</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Fee Description / Subject <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $invoice->title) }}" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Subtotal ({{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="subtotal" id="subtotal" class="form-control" value="{{ old('subtotal', $invoice->subtotal) }}" required oninput="calculateTotal()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ \App\Support\CountryProfile::taxLabel() }} (%)</label>
                    <input type="number" step="0.01" name="tax_percentage" id="tax_percentage" class="form-control" value="{{ old('tax_percentage', $invoice->tax_percentage) }}" oninput="calculateTotal()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Discount ({{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }})</label>
                    <input type="number" step="0.01" name="discount_amount" id="discount_amount" class="form-control" value="{{ old('discount_amount', $invoice->discount_amount) }}" oninput="calculateTotal()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Net Total</label>
                    <input type="text" id="calculated_total" class="form-control bg-light fw-bold text-primary" readonly>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                    <input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date', $invoice->invoice_date->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '') }}">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $invoice->notes) }}</textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-check2 me-1"></i> Update Invoice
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
