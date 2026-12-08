@extends('layouts.app')

@section('title', 'Client Profile - ' . $client->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="{{ route('clients.index') }}" class="text-secondary small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Back to Clients
        </a>
        <div class="d-flex align-items-center gap-2 mt-1">
            <h1 class="page-title">{{ $client->name }}</h1>
            <span class="badge bg-light text-secondary border fw-mono">{{ $client->client_code }}</span>
            @if($client->status === 'active')
                <span class="badge bg-success-subtle text-success">Active</span>
            @else
                <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
            @endif
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('cases.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-folder-plus me-1"></i> Add Case
        </a>
        <a href="{{ route('invoices.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-receipt me-1"></i> New Invoice
        </a>
        <a href="{{ route('payments.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-cash me-1"></i> Record Payment
        </a>
        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-sm btn-light border">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
    </div>
</div>

<!-- Financial & Case Highlights -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-briefcase"></i></div>
            <div>
                <div class="stat-label">Total Cases</div>
                <div class="stat-value">{{ $client->cases->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="stat-label">Total Invoiced</div>
                <div class="stat-value">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($client->total_billed, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></div>
            <div>
                <div class="stat-label">Total Received</div>
                <div class="stat-value">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($client->total_paid, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-exclamation-circle"></i></div>
            <div>
                <div class="stat-label">Outstanding Balance</div>
                <div class="stat-value text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($client->outstanding_balance, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Client Profile Cards -->
<div class="row g-3">
    <!-- Contact Info Card -->
    <div class="col-12 col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-person-lines-fill me-2 text-primary"></i> Contact & Details</div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size: 12.5px;">
                    <dt class="col-5 text-muted">Client Type:</dt>
                    <dd class="col-7"><span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($client->client_type) }}</span></dd>

                    <dt class="col-5 text-muted">Phone:</dt>
                    <dd class="col-7 fw-semibold">{{ $client->phone }}</dd>

                    <dt class="col-5 text-muted">Alt. Phone:</dt>
                    <dd class="col-7">{{ $client->alternate_phone ?: '—' }}</dd>

                    <dt class="col-5 text-muted">Email:</dt>
                    <dd class="col-7">{{ $client->email ?: '—' }}</dd>

                    @if($client->company_name)
                        <dt class="col-5 text-muted">Company:</dt>
                        <dd class="col-7">{{ $client->company_name }}</dd>
                    @endif

                    @if($client->tax_id)
                        <dt class="col-5 text-muted">{{ \App\Support\CountryProfile::taxIdLabel() }}:</dt>
                        <dd class="col-7">{{ $client->tax_id }}</dd>
                    @endif

                    <dt class="col-5 text-muted">Address:</dt>
                    <dd class="col-7">{{ $client->address ?: '—' }}</dd>

                    <dt class="col-5 text-muted">City / State:</dt>
                    <dd class="col-7">{{ $client->city ?: '—' }}{{ $client->state ? ', ' . $client->state : '' }}</dd>

                    <dt class="col-5 text-muted">Postal Code:</dt>
                    <dd class="col-7">{{ $client->postal_code ?: '—' }}</dd>

                    <dt class="col-5 text-muted">Emergency:</dt>
                    <dd class="col-7">{{ $client->emergency_contact ?: '—' }}</dd>
                </dl>
            </div>
        </div>

        @if($client->notes)
            <div class="card">
                <div class="card-header"><i class="bi bi-sticky text-warning me-2"></i> Advocate Notes</div>
                <div class="card-body bg-light text-secondary" style="font-size: 12px; white-space: pre-line;">{{ $client->notes }}</div>
            </div>
        @endif
    </div>

    <!-- Client Tabs: Cases, Invoices, Payments, Documents -->
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header p-2">
                <ul class="nav nav-tabs card-header-tabs" id="clientTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active py-2" id="cases-tab" data-bs-toggle="tab" data-bs-target="#cases-pane" type="button">
                            <i class="bi bi-folder2-open me-1"></i> Cases ({{ $client->cases->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-2" id="invoices-tab" data-bs-toggle="tab" data-bs-target="#invoices-pane" type="button">
                            <i class="bi bi-receipt me-1"></i> Invoices ({{ $client->invoices->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-2" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments-pane" type="button">
                            <i class="bi bi-cash-stack me-1"></i> Payment History ({{ $client->payments->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-2" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents-pane" type="button">
                            <i class="bi bi-files me-1"></i> Documents ({{ $client->documents->count() }})
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-0">
                <div class="tab-content" id="clientTabsContent">
                    <!-- Cases Pane -->
                    <div class="tab-pane fade show active" id="cases-pane" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Case No</th>
                                        <th>Title & Category</th>
                                        <th>Court</th>
                                        <th>Next Hearing</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($client->cases as $c)
                                        <tr>
                                            <td>
                                                <a href="{{ route('cases.show', $c->id) }}" class="fw-semibold text-primary text-decoration-none">
                                                    {{ $c->case_number }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="fw-medium">{{ $c->case_title }}</div>
                                                <small class="text-muted">{{ $c->category->name ?? 'General' }}</small>
                                            </td>
                                            <td>{{ $c->effective_court_name }}</td>
                                            <td>
                                                @if($c->next_hearing_date)
                                                    <span class="badge bg-danger-subtle text-danger">{{ $c->next_hearing_date->format('d M Y') }}</span>
                                                @else
                                                    <span class="text-muted small">None scheduled</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">{{ ucfirst(str_replace('_', ' ', $c->status)) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('cases.show', $c->id) }}" class="btn btn-sm btn-light border py-0 px-2">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                No cases filed for this client yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Invoices Pane -->
                    <div class="tab-pane fade" id="invoices-pane" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice No</th>
                                        <th>Title</th>
                                        <th>Date</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Balance</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($client->invoices as $inv)
                                        <tr>
                                            <td class="fw-semibold">
                                                <a href="{{ route('invoices.show', $inv->id) }}" class="text-dark text-decoration-none">
                                                    {{ $inv->invoice_number }}
                                                </a>
                                            </td>
                                            <td>{{ $inv->title }}</td>
                                            <td>{{ $inv->invoice_date->format('d M Y') }}</td>
                                            <td class="text-end fw-semibold">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($inv->total_amount, 2) }}</td>
                                            <td class="text-end text-danger fw-semibold">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($inv->balance_amount, 2) }}</td>
                                            <td>
                                                @if($inv->status === 'paid')
                                                    <span class="badge bg-success-subtle text-success">Paid</span>
                                                @elseif($inv->status === 'partially_paid')
                                                    <span class="badge bg-warning-subtle text-warning">Partial</span>
                                                @else
                                                    <span class="badge bg-danger-subtle text-danger">Unpaid</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('invoices.show', $inv->id) }}" class="btn btn-sm btn-light border py-0 px-2">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">No invoices generated for this client.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payments Pane -->
                    <div class="tab-pane fade" id="payments-pane" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Receipt No</th>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th class="text-end">Amount</th>
                                        <th class="text-end">Receipt</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($client->payments as $pmt)
                                        <tr>
                                            <td class="fw-semibold">{{ $pmt->payment_number }}</td>
                                            <td>{{ $pmt->payment_date->format('d M Y') }}</td>
                                            <td><span class="badge bg-light text-dark border">{{ strtoupper($pmt->payment_method) }}</span></td>
                                            <td>{{ $pmt->transaction_reference ?: ($pmt->cheque_number ? 'Chq: ' . $pmt->cheque_number : '—') }}</td>
                                            <td class="text-end fw-bold text-success">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($pmt->amount, 2) }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('payments.receipt', $pmt->id) }}" class="btn btn-sm btn-outline-secondary py-0 px-2">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No payments recorded from this client.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Documents Pane -->
                    <div class="tab-pane fade" id="documents-pane" role="tabpanel">
                        <div class="p-3 text-end">
                            <a href="{{ route('documents.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-upload me-1"></i> Upload Document
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Size</th>
                                        <th>Date</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($client->documents as $doc)
                                        <tr>
                                            <td>
                                                <i class="bi {{ $doc->icon }} me-1"></i>
                                                <span class="fw-medium">{{ $doc->title }}</span>
                                                <div class="text-muted small">{{ $doc->file_name }}</div>
                                            </td>
                                            <td><span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($doc->category) }}</span></td>
                                            <td>{{ $doc->formatted_size }}</td>
                                            <td>{{ $doc->created_at->format('d M Y') }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('documents.preview', $doc->id) }}" target="_blank" class="btn btn-sm btn-light border py-0 px-2">Preview</a>
                                                <a href="{{ route('documents.download', $doc->id) }}" class="btn btn-sm btn-light border py-0 px-2">Download</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No documents stored for this client.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
