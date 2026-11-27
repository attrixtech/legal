@extends('layouts.app')

@section('title', 'Practice Reports')

@section('content')
<div class="mb-3">
    <h1 class="page-title">Practice & Financial Reports</h1>
    <div class="text-muted small">Generate analytical reports with instant PDF printing and Excel/CSV export</div>
</div>

<div class="row g-3">
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-primary-subtle text-primary me-3" style="width:38px;height:38px;"><i class="bi bi-folder2-open"></i></div>
                    <h6 class="fw-bold mb-0">Cases Register Report</h6>
                </div>
                <p class="text-muted small mb-3">Comprehensive list of all active, disposed, and pending court cases with filing dates and next hearing schedules.</p>
                <a href="{{ route('reports.cases') }}" class="btn btn-sm btn-outline-primary w-100">Open Cases Report &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-info-subtle text-info me-3" style="width:38px;height:38px;"><i class="bi bi-people"></i></div>
                    <h6 class="fw-bold mb-0">Clients Directory Report</h6>
                </div>
                <p class="text-muted small mb-3">Complete client summary segmented by Individual, Corporate, and Organization types with total case counts.</p>
                <a href="{{ route('reports.clients') }}" class="btn btn-sm btn-outline-info w-100">Open Clients Report &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-danger-subtle text-danger me-3" style="width:38px;height:38px;"><i class="bi bi-bank"></i></div>
                    <h6 class="fw-bold mb-0">Court Hearings Report</h6>
                </div>
                <p class="text-muted small mb-3">Cause list and hearing history filtered by date range, listing status, and judicial orders.</p>
                <a href="{{ route('reports.hearings') }}" class="btn btn-sm btn-outline-danger w-100">Open Hearings Report &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-success-subtle text-success me-3" style="width:38px;height:38px;"><i class="bi bi-cash-stack"></i></div>
                    <h6 class="fw-bold mb-0">Fee Collections Report</h6>
                </div>
                <p class="text-muted small mb-3">Detailed ledger of all professional fee receipts, advances, and payments by payment mode and date.</p>
                <a href="{{ route('reports.collections') }}" class="btn btn-sm btn-outline-success w-100">Open Collections Report &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-warning-subtle text-warning me-3" style="width:38px;height:38px;"><i class="bi bi-clock-history"></i></div>
                    <h6 class="fw-bold mb-0">Pending Payments & Dues</h6>
                </div>
                <p class="text-muted small mb-3">Outstanding invoice balances and overdue client receivables awaiting collection.</p>
                <a href="{{ route('reports.pending_payments') }}" class="btn btn-sm btn-outline-warning text-dark w-100">Open Pending Dues Report &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="stat-icon bg-secondary-subtle text-secondary me-3" style="width:38px;height:38px;"><i class="bi bi-wallet2"></i></div>
                    <h6 class="fw-bold mb-0">Expenses Report</h6>
                </div>
                <p class="text-muted small mb-3">Breakdown of court fees, stamp duties, travel, and office expenses by category and case.</p>
                <a href="{{ route('reports.expenses') }}" class="btn btn-sm btn-outline-secondary w-100">Open Expenses Report &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-primary-subtle">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div class="d-flex align-items-center mb-2 mb-md-0">
                    <div class="stat-icon bg-primary text-white me-3" style="width:44px;height:44px;"><i class="bi bi-graph-up-arrow"></i></div>
                    <div>
                        <h6 class="fw-bold mb-0">Monthly Income & Net Profit Report</h6>
                        <div class="text-muted small">Annual month-by-month comparison of fee collections against practice expenses and net profit.</div>
                    </div>
                </div>
                <a href="{{ route('reports.profit') }}" class="btn btn-sm btn-primary px-4">View Profit & Loss Statement &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
