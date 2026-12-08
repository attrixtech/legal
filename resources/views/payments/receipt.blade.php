@extends('layouts.app')

@section('title', 'Receipt ' . $payment->payment_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <a href="{{ route('payments.index') }}" class="text-secondary small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Back to Payments
        </a>
        <h1 class="page-title mt-1">Money Receipt: {{ $payment->payment_number }}</h1>
    </div>
    <button onclick="window.print()" class="btn btn-sm btn-primary btn-print">
        <i class="bi bi-printer me-1"></i> Print / Save PDF Receipt
    </button>
</div>

<!-- Printable Receipt -->
<div class="card mx-auto" style="max-width: 780px;">
    <div class="card-body p-4">
        <!-- Header -->
        <div class="row border-bottom pb-3 mb-4 align-items-center">
            <div class="col-7">
                <h4 class="fw-bold text-dark mb-1">{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</h4>
                <div class="text-secondary small">
                    {{ \App\Models\Setting::get('advocate_name', 'Advocate') }}
                    @if(\App\Models\Setting::get('enrollment_number'))
                        &bull; Enr. No: {{ \App\Models\Setting::get('enrollment_number') }}
                    @endif
                </div>
                <div class="text-muted small mt-1">
                    {{ \App\Models\Setting::get('office_address', \App\Support\CountryProfile::street()) }}
                    {{ \App\Models\Setting::get('city', \App\Support\CountryProfile::city()) ? ', ' . \App\Models\Setting::get('city', \App\Support\CountryProfile::city()) : '' }}
                </div>
                <div class="text-muted small">
                    @php
                        $firmPhone = \App\Models\Setting::get('phone', \App\Support\CountryProfile::phone());
                        $firmEmail = \App\Models\Setting::get('email', \App\Support\CountryProfile::brandEmail('billing'));
                    @endphp
                    @if($firmPhone) Ph: {{ $firmPhone }} @endif
                    @if($firmEmail) &bull; {{ $firmEmail }} @endif
                </div>
            </div>
            <div class="col-5 text-end">
                <div class="text-uppercase text-muted small fw-bold">OFFICIAL MONEY RECEIPT</div>
                <h5 class="fw-bold text-success mb-1">{{ $payment->payment_number }}</h5>
                <div class="small text-secondary">Date: <strong>{{ $payment->payment_date->format('d M Y') }}</strong></div>
            </div>
        </div>

        <!-- Receipt Body -->
        <div class="bg-light p-3 rounded border mb-4">
            <div class="row g-3">
                <div class="col-md-7">
                    <div class="text-muted small">Received with thanks from:</div>
                    <div class="fw-bold fs-6 text-dark">{{ $payment->client->name ?? 'Client' }}</div>
                    @if($payment->client && $payment->client->phone)
                        <div class="small text-secondary">Phone: {{ $payment->client->phone }}</div>
                    @endif
                </div>
                <div class="col-md-5 text-md-end">
                    <div class="text-muted small">Amount Received:</div>
                    <div class="fw-bold fs-4 text-success">
                        {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($payment->amount, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-bordered table-sm mb-4">
            <tbody>
                <tr>
                    <th class="bg-light w-25">Payment Method</th>
                    <td>{{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</td>
                    <th class="bg-light w-25">Reference / UTR</th>
                    <td>{{ $payment->transaction_reference ?: ($payment->cheque_number ?: 'N/A') }}</td>
                </tr>
                @if($payment->bank_name || $payment->cheque_date)
                    <tr>
                        <th class="bg-light">Bank Name</th>
                        <td>{{ $payment->bank_name ?: '—' }}</td>
                        <th class="bg-light">Cheque Date</th>
                        <td>{{ $payment->cheque_date ? $payment->cheque_date->format('d M Y') : '—' }}</td>
                    </tr>
                @endif
                <tr>
                    <th class="bg-light">Against Invoice</th>
                    <td>{{ $payment->invoice ? $payment->invoice->invoice_number . ' (' . $payment->invoice->title . ')' : 'Advance / Retainer Fee' }}</td>
                    <th class="bg-light">Case Reference</th>
                    <td>{{ $payment->legalCase ? $payment->legalCase->case_number . ' - ' . $payment->legalCase->case_title : 'General Account' }}</td>
                </tr>
                @if($payment->notes)
                    <tr>
                        <th class="bg-light">Remarks</th>
                        <td colspan="3">{{ $payment->notes }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        @if($payment->invoice)
            <div class="alert alert-light border d-flex justify-content-between align-items-center py-2 px-3 mb-4 small">
                <span>Invoice Total: <strong>{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($payment->invoice->total_amount, 2) }}</strong></span>
                <span>Total Paid: <strong class="text-success">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($payment->invoice->paid_amount, 2) }}</strong></span>
                <span>Remaining Balance: <strong class="text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($payment->invoice->balance_amount, 2) }}</strong></span>
            </div>
        @endif

        <!-- Footer -->
        <div class="border-top pt-3 d-flex justify-content-between align-items-end text-muted small">
            <div>
                <div>Received by: {{ $payment->recipient->name ?? 'Authorized Staff' }}</div>
                <div class="mt-1">{{ \App\Models\Setting::get('receipt_footer_note', 'Subject to realization of cheque/transfer.') }}</div>
                @if(filled(config('branding.powered_by')))
                    <div class="mt-1">{{ config('branding.powered_by') }}</div>
                @endif
            </div>
            <div class="text-end">
                <div class="mb-3">For <strong>{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</strong></div>
                <div class="border-top pt-1 px-4">Advocate / Authorized Signatory</div>
            </div>
        </div>
    </div>
</div>
@endsection
