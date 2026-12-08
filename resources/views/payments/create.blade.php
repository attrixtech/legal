@extends('layouts.app')

@section('title', 'Record Client Payment')

@section('content')
<div class="mb-3">
    <a href="{{ route('payments.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Payments
    </a>
    <h1 class="page-title mt-1">Record Fee Payment & Generate Receipt</h1>
</div>

<div class="card">
    <div class="card-header">Payment Receipt Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('payments.store') }}" id="paymentForm">
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Receipt Number (Auto)</label>
                    <input type="text" class="form-control bg-light" value="{{ $suggestedReceiptNumber }}" readonly>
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
                    <label class="form-label">Apply to Pending Invoice (Optional)</label>
                    <select name="invoice_id" id="invoiceSelect" class="form-select" onchange="fillInvoiceAmount()">
                        <option value="" data-balance="">Advance / General Retainer (No Invoice)</option>
                        @foreach($invoices as $inv)
                            <option value="{{ $inv->id }}"
                                data-balance="{{ $inv->balance_amount }}"
                                data-client="{{ $inv->client_id }}"
                                data-case="{{ $inv->case_id }}"
                                {{ (old('invoice_id', $selectedInvoiceId) == $inv->id) ? 'selected' : '' }}>
                                {{ $inv->invoice_number }} - {{ $inv->client->name ?? '' }} (Due: {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($inv->balance_amount, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Associated Case (Optional)</label>
                    <select name="case_id" id="caseSelect" class="form-select">
                        <option value="">None / General Account</option>
                        @foreach($cases as $case)
                            <option value="{{ $case->id }}" {{ (old('case_id', $selectedCaseId) == $case->id) ? 'selected' : '' }}>
                                {{ $case->case_number }} - {{ $case->case_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Amount Received ({{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="amount" id="amountInput" class="form-control fw-bold text-success" value="{{ old('amount', $prefillInvoice ? $prefillInvoice->balance_amount : '') }}" required placeholder="0.00">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                    <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                    <select name="payment_method" id="paymentMethod" class="form-select" required onchange="toggleMethodFields()">
                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="upi" {{ old('payment_method') == 'upi' ? 'selected' : '' }}>UPI / QR Payment</option>
                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer (NEFT / RTGS / IMPS)</option>
                        <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                        <option value="demand_draft" {{ old('payment_method') == 'demand_draft' ? 'selected' : '' }}>Demand Draft (DD)</option>
                        <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Debit / Credit Card</option>
                        <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online Portal</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Transaction Reference / UTR / UPI Ref</label>
                    <input type="text" name="transaction_reference" class="form-control" value="{{ old('transaction_reference') }}" placeholder="e.g. UTR3124567890">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name') }}" placeholder="e.g. HDFC Bank, SBI">
                </div>
            </div>

            <div class="row g-3 mb-3" id="chequeFields" style="display: none;">
                <div class="col-md-6">
                    <label class="form-label">Cheque / DD Number</label>
                    <input type="text" name="cheque_number" class="form-control" value="{{ old('cheque_number') }}" placeholder="6-digit cheque number">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Cheque / DD Date</label>
                    <input type="date" name="cheque_date" class="form-control" value="{{ old('cheque_date') }}">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Notes / Payment Remarks</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Part payment towards drafting / Full & final settlement...">{{ old('notes') }}</textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-success px-3" onclick="this.disabled=true; this.form.submit();">
                    <i class="bi bi-check2-circle me-1"></i> Record Payment & Print Receipt
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleMethodFields() {
        const method = document.getElementById('paymentMethod').value;
        const chequeFields = document.getElementById('chequeFields');
        chequeFields.style.display = (method === 'cheque' || method === 'demand_draft') ? 'flex' : 'none';
    }

    function fillInvoiceAmount() {
        const sel = document.getElementById('invoiceSelect');
        const opt = sel.options[sel.selectedIndex];
        const balance = opt.getAttribute('data-balance');
        if (balance) {
            document.getElementById('amountInput').value = balance;
        }
    }

    toggleMethodFields();
</script>
@endsection
