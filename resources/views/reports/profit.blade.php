@extends('layouts.app')

@section('title', 'Monthly Income & Profit Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <a href="{{ route('reports.index') }}" class="text-secondary small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Reports Hub</a>
        <h1 class="page-title mt-1">Monthly Income & Net Profit Report ({{ $year }})</h1>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-1">
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (CSV)
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-primary">
            <i class="bi bi-printer me-1"></i> Print / Save PDF
        </button>
    </div>
</div>

<!-- Annual Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-4">
        <div class="card stat-card mb-0">
            <div>
                <div class="stat-label">Annual Gross Collections ({{ $year }})</div>
                <div class="stat-value text-success">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($annualIncome, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card stat-card mb-0">
            <div>
                <div class="stat-label">Annual Practice Expenses ({{ $year }})</div>
                <div class="stat-value text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($annualExpense, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card stat-card mb-0">
            <div>
                <div class="stat-label">Net Annual Practice Profit ({{ $year }})</div>
                <div class="stat-value {{ $annualProfit >= 0 ? 'text-primary' : 'text-danger' }}">
                    {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($annualProfit, 2) }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><strong>{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</strong> &mdash; Month-by-Month Profit & Loss ({{ $year }})</span>
        <span class="text-muted small">Generated: {{ date('d M Y') }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th class="text-end">Fee Collections (Income)</th>
                        <th class="text-end">Practice Expenses</th>
                        <th class="text-end">Net Profit / Loss</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($monthsData as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row['month_name'] }} {{ $year }}</td>
                            <td class="text-end text-success fw-semibold">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($row['income'], 2) }}</td>
                            <td class="text-end text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($row['expense'], 2) }}</td>
                            <td class="text-end fw-bold {{ $row['profit'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($row['profit'], 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th>Total {{ $year }}</th>
                        <th class="text-end text-success">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($annualIncome, 2) }}</th>
                        <th class="text-end text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($annualExpense, 2) }}</th>
                        <th class="text-end {{ $annualProfit >= 0 ? 'text-primary' : 'text-danger' }}">
                            {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($annualProfit, 2) }}
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
