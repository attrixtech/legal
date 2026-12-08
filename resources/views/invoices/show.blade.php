@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <a href="{{ route('invoices.index') }}" class="text-secondary small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Back to Invoices
        </a>
        <h1 class="page-title mt-1">Fee Invoice: {{ $invoice->invoice_number }}</h1>
    </div>
    <div class="d-flex gap-2">
        @if($invoice->balance_amount > 0)
            <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="btn btn-sm btn-success">
                <i class="bi bi-cash me-1"></i> Record Payment
            </a>
        @endif
        <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-primary btn-print">
            <i class="bi bi-printer me-1"></i> Print / Save PDF
        </button>
    </div>
</div>

<!-- Printable Invoice Card -->
<div class="card">
    <div class="card-body p-4">
        <!-- Letterhead -->
        <div class="row border-bottom pb-3 mb-4 align-items-center">
            <div class="col-7">
                <h4 class="fw-bold text-dark mb-1">{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</h4>
                <div class="text-secondary small">
                    {{ \App\Models\Setting::get('advocate_name', 'Advocate') }}
                    @if(\App\Models\Setting::get('enrollment_number'))
                        &bull; Bar Enrollment: {{ \App\Models\Setting::get('enrollment_number') }}
                    @endif
                </div>
                <div class="text-muted small mt-1">
                    {{ \App\Models\Setting::get('office_address', \App\Support\CountryProfile::street()) }}
                    {{ \App\Models\Setting::get('city', \App\Support\CountryProfile::city()) ? ', ' . \App\Models\Setting::get('city', \App\Support\CountryProfile::city()) : '' }}
                    {{ \App\Models\Setting::get('state', \App\Support\CountryProfile::state()) ? ', ' . \App\Models\Setting::get('state', \App\Support\CountryProfile::state()) : '' }}
                    {{ \App\Models\Setting::get('postal_code', \App\Support\CountryProfile::postalCode()) ? ' - ' . \App\Models\Setting::get('postal_code', \App\Support\CountryProfile::postalCode()) : '' }}
                </div>
                <div class="text-muted small">
                    @php
                        $firmPhone = \App\Models\Setting::get('phone', \App\Support\CountryProfile::phone());
                        $firmEmail = \App\Models\Setting::get('email', \App\Support\CountryProfile::brandEmail('billing'));
                    @endphp
                    @if($firmPhone) Ph: {{ $firmPhone }} @endif
                    @if($firmEmail) &bull; Email: {{ $firmEmail }} @endif
                </div>
            </div>
            <div class="col-5 text-end">
                <div class="text-uppercase text-muted small fw-bold">FEE INVOICE</div>
                <h5 class="fw-bold text-primary mb-1">{{ $invoice->invoice_number }}</h5>
                <div class="small text-secondary">Date: <strong>{{ $invoice->invoice_date->format('d M Y') }}</strong></div>
                @if($invoice->due_date)
                    <div class="small text-secondary">Due Date: <strong>{{ $invoice->due_date->format('d M Y') }}</strong></div>
                @endif
                <div class="mt-2">
                    @if($invoice->status === 'paid')
                        <span class="badge bg-success fs-6 px-3">PAID</span>
                    @elseif($invoice->status === 'partially_paid')
                        <span class="badge bg-warning text-dark">PARTIALLY PAID</span>
                    @else
                        <span class="badge bg-danger">UNPAID</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bill To & Case Details -->
        <div class="row mb-4">
            <div class="col-6">
                <div class="text-uppercase text-muted small fw-bold mb-1">Billed To</div>
                <div class="fw-bold text-dark">{{ $invoice->client->name ?? 'Client' }}</div>
                @if($invoice->client && $invoice->client->company_name)
                    <div class="small text-secondary">{{ $invoice->client->company_name }}</div>
                @endif
                @if($invoice->client && $invoice->client->address)
                    <div class="small text-muted">{{ $invoice->client->address }}, {{ $invoice->client->city }}</div>
                @endif
                @if($invoice->client && $invoice->client->phone)
                    <div class="small text-muted">Ph: {{ $invoice->client->phone }}</div>
                @endif
                @if($invoice->client && $invoice->client->tax_id)
                    <div class="small text-muted">{{ \App\Support\CountryProfile::taxIdLabel() }}: {{ $invoice->client->tax_id }}</div>
                @endif
            </div>
            <div class="col-6 text-end">
                @if($invoice->legalCase)
                    <div class="text-uppercase text-muted small fw-bold mb-1">Matter / Case Reference</div>
                    <div class="fw-semibold text-dark">{{ $invoice->legalCase->case_number }}</div>
                    <div class="small text-secondary">{{ $invoice->legalCase->case_title }}</div>
                    <div class="small text-muted">{{ $invoice->legalCase->effective_court_name }}</div>
                @endif
            </div>
        </div>

        <!-- Line Items Table -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Description of Legal Services</th>
                        <th style="width: 180px;">Fee Category</th>
                        <th class="text-end" style="width: 150px;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="py-3">
                            <div class="fw-semibold text-dark">{{ $invoice->title }}</div>
                            @if($invoice->notes)
                                <div class="text-muted small mt-1">{{ $invoice->notes }}</div>
                            @endif
                        </td>
                        <td class="py-3">{{ ucfirst(str_replace('_', ' ', $invoice->fee_type)) }}</td>
                        <td class="text-end py-3 fw-semibold">
                            {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($invoice->subtotal, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="row justify-content-end mb-4">
            <div class="col-md-5">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted">Subtotal:</td>
                        <td class="text-end fw-semibold">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($invoice->subtotal, 2) }}</td>
                    </tr>
                    @if($invoice->tax_amount > 0)
                        <tr>
                            <td class="text-muted">{{ \App\Support\CountryProfile::taxLabel() }} ({{ $invoice->tax_percentage }}%):</td>
                            <td class="text-end">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($invoice->tax_amount, 2) }}</td>
                        </tr>
                    @endif
                    @if($invoice->discount_amount > 0)
                        <tr>
                            <td class="text-muted">Discount:</td>
                            <td class="text-end text-success">-{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($invoice->discount_amount, 2) }}</td>
                        </tr>
                    @endif
                    <tr class="border-top">
                        <td class="fw-bold text-dark">Total Invoice Amount:</td>
                        <td class="text-end fw-bold text-dark fs-6">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($invoice->total_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="text-success">Amount Paid:</td>
                        <td class="text-end text-success fw-semibold">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($invoice->paid_amount, 2) }}</td>
                    </tr>
                    <tr class="border-top">
                        <td class="fw-bold text-danger">Balance Due:</td>
                        <td class="text-end fw-bold text-danger fs-6">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($invoice->balance_amount, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Payment History for this invoice -->
        @if($invoice->payments->count() > 0)
            <div class="border-top pt-3 mb-4">
                <h6 class="fw-bold text-secondary small text-uppercase mb-2">Payments Applied</h6>
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Receipt #</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end no-print">Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->payments as $pmt)
                            <tr>
                                <td>{{ $pmt->payment_number }}</td>
                                <td>{{ $pmt->payment_date->format('d M Y') }}</td>
                                <td>{{ strtoupper($pmt->payment_method) }}</td>
                                <td>{{ $pmt->transaction_reference ?: ($pmt->cheque_number ?: '—') }}</td>
                                <td class="text-end text-success fw-semibold">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($pmt->amount, 2) }}</td>
                                <td class="text-end no-print">
                                    <a href="{{ route('payments.receipt', $pmt->id) }}" class="btn btn-sm btn-link p-0">Print Receipt</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Footer -->
        <div class="border-top pt-3 d-flex justify-content-between align-items-end text-muted small">
            <div>
                <div>{{ \App\Models\Setting::get('receipt_footer_note', 'Thank you for your trust. Please quote invoice number when making payments.') }}</div>
                @if(filled(config('branding.powered_by')))
                    <div class="mt-1">{{ config('branding.powered_by') }}</div>
                @endif
            </div>
            <div class="text-end">
                <div class="mb-3">For <strong>{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</strong></div>
                <div class="border-top pt-1 px-3">Authorized Signatory</div>
            </div>
        </div>
    </div>
</div>
@endsection
