@extends('layouts.app')

@section('title', 'Case: ' . $case->case_number)

@section('content')
<!-- Header & Quick Actions -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="{{ route('cases.index') }}" class="text-secondary small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Back to Cases
        </a>
        <div class="d-flex align-items-center gap-2 mt-1">
            <h1 class="page-title">{{ $case->case_title }}</h1>
            <span class="badge bg-light text-secondary border fw-mono">{{ $case->case_number }}</span>
            @php
                $statusBadges = [
                    'pre_filing' => 'bg-secondary-subtle text-secondary',
                    'active' => 'bg-primary-subtle text-primary',
                    'hearing' => 'bg-warning-subtle text-warning',
                    'evidence' => 'bg-info-subtle text-info',
                    'arguments' => 'bg-warning-subtle text-dark',
                    'order_reserved' => 'bg-dark-subtle text-dark',
                    'disposed' => 'bg-success-subtle text-success',
                    'appealed' => 'bg-danger-subtle text-danger',
                    'closed' => 'bg-secondary text-white',
                ];
            @endphp
            <span class="badge {{ $statusBadges[$case->status] ?? 'bg-light text-dark' }}">
                {{ ucfirst(str_replace('_', ' ', $case->status)) }}
            </span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('hearings.create', ['case_id' => $case->id]) }}" class="btn btn-sm btn-danger">
            <i class="bi bi-calendar-plus me-1"></i> Record Hearing
        </a>
        <a href="{{ route('documents.create', ['case_id' => $case->id]) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-upload me-1"></i> Upload Doc
        </a>
        <a href="{{ route('invoices.create', ['case_id' => $case->id, 'client_id' => $case->client_id]) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-receipt me-1"></i> Bill Client
        </a>
        <a href="{{ route('cases.edit', $case->id) }}" class="btn btn-sm btn-light border">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
    </div>
</div>

<!-- Highlight Metrics -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-calendar-event"></i></div>
            <div>
                <div class="stat-label">Next Hearing Date</div>
                <div class="stat-value fs-6 fw-bold {{ $case->next_hearing_date ? 'text-danger' : 'text-muted' }}">
                    {{ $case->next_hearing_date ? $case->next_hearing_date->format('d M Y') : 'Not Scheduled' }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-bank"></i></div>
            <div>
                <div class="stat-label">Court & Forum</div>
                <div class="stat-value fs-6 fw-semibold text-truncate" style="max-width: 160px;" title="{{ $case->effective_court_name }}">
                    {{ $case->effective_court_name }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-coin"></i></div>
            <div>
                <div class="stat-label">Agreed Professional Fee</div>
                <div class="stat-value fs-6 fw-bold">
                    {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($case->total_agreed_fee, 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-cash-stack"></i></div>
            <div>
                <div class="stat-label">Fee Balance Due</div>
                <div class="stat-value fs-6 fw-bold text-danger">
                    {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($case->balance_fee, 2) }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Left Column: Case Profile Particulars -->
    <div class="col-12 col-lg-4">
        <!-- Particulars Card -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle text-primary me-2"></i> Case Particulars</span>
                <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($case->priority) }} Priority</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size: 12.5px;">
                    <dt class="col-5 text-muted">Client:</dt>
                    <dd class="col-7">
                        @if($case->client)
                            <a href="{{ route('clients.show', $case->client->id) }}" class="fw-semibold text-primary text-decoration-none">
                                {{ $case->client->name }}
                            </a>
                            <div class="text-muted small">{{ $case->client->phone }}</div>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </dd>

                    <dt class="col-5 text-muted">Category:</dt>
                    <dd class="col-7">{{ $case->category->name ?? 'General' }}</dd>

                    <dt class="col-5 text-muted">Reg / Suit No:</dt>
                    <dd class="col-7 fw-semibold">{{ $case->registration_number ?: 'Pending Reg.' }}</dd>

                    <dt class="col-5 text-muted">CNR Number:</dt>
                    <dd class="col-7 fw-mono">{{ $case->cnr_number ?: '—' }}</dd>

                    <dt class="col-5 text-muted">Filing Date:</dt>
                    <dd class="col-7">{{ $case->filing_date ? $case->filing_date->format('d M Y') : '—' }}</dd>

                    <dt class="col-5 text-muted">Petitioner:</dt>
                    <dd class="col-7">{{ $case->plaintiff ?: '—' }}</dd>

                    <dt class="col-5 text-muted">Respondent:</dt>
                    <dd class="col-7">{{ $case->defendant ?: '—' }}</dd>

                    <dt class="col-5 text-muted">Opp. Counsel:</dt>
                    <dd class="col-7">{{ $case->opposite_party_advocate ?: '—' }}</dd>

                    <dt class="col-5 text-muted">Presiding Judge:</dt>
                    <dd class="col-7">{{ $case->judge_name ? 'Hon. ' . $case->judge_name : '—' }}</dd>

                    @if($case->act_sections)
                        <dt class="col-5 text-muted">Acts & Secs:</dt>
                        <dd class="col-7 text-primary fw-medium">{{ $case->act_sections }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        <!-- Quick Status Transition Form -->
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-arrow-repeat text-secondary me-2"></i> Update Stage & Status</div>
            <div class="card-body">
                <form action="{{ route('cases.status.update', $case->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-2">
                        <label class="form-label">Current Case Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="pre_filing" {{ $case->status == 'pre_filing' ? 'selected' : '' }}>Pre-Filing</option>
                            <option value="active" {{ $case->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="hearing" {{ $case->status == 'hearing' ? 'selected' : '' }}>Hearing</option>
                            <option value="evidence" {{ $case->status == 'evidence' ? 'selected' : '' }}>Evidence</option>
                            <option value="arguments" {{ $case->status == 'arguments' ? 'selected' : '' }}>Arguments</option>
                            <option value="order_reserved" {{ $case->status == 'order_reserved' ? 'selected' : '' }}>Order Reserved</option>
                            <option value="disposed" {{ $case->status == 'disposed' ? 'selected' : '' }}>Disposed</option>
                            <option value="appealed" {{ $case->status == 'appealed' ? 'selected' : '' }}>Appealed</option>
                            <option value="closed" {{ $case->status == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Procedural Stage</label>
                        <input type="text" name="stage" class="form-control form-control-sm" value="{{ $case->stage }}" placeholder="e.g. Cross-examination of PW-1">
                    </div>
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                        Update Status & Stage
                    </button>
                </form>
            </div>
        </div>

        @if($case->description || $case->relief_sought)
            <div class="card">
                <div class="card-header"><i class="bi bi-file-text text-secondary me-2"></i> Case Facts & Prayers</div>
                <div class="card-body">
                    @if($case->description)
                        <h6 class="text-muted small fw-bold text-uppercase">Summary of Facts</h6>
                        <div class="text-secondary small mb-3" style="white-space: pre-line;">{{ $case->description }}</div>
                    @endif
                    @if($case->relief_sought)
                        <h6 class="text-muted small fw-bold text-uppercase">Relief Sought</h6>
                        <div class="text-secondary small" style="white-space: pre-line;">{{ $case->relief_sought }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column: Case Management Tabs -->
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header p-2">
                <ul class="nav nav-tabs card-header-tabs" id="caseTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active py-2" id="hearings-tab" data-bs-toggle="tab" data-bs-target="#hearings-pane" type="button">
                            <i class="bi bi-bank me-1 text-danger"></i> Hearing History ({{ $case->hearings->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-2" id="docs-tab" data-bs-toggle="tab" data-bs-target="#docs-pane" type="button">
                            <i class="bi bi-files me-1 text-primary"></i> Documents ({{ $case->documents->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-2" id="financials-tab" data-bs-toggle="tab" data-bs-target="#financials-pane" type="button">
                            <i class="bi bi-cash-stack me-1 text-success"></i> Fees & Billing
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-2" id="tasks-tab" data-bs-toggle="tab" data-bs-target="#tasks-pane" type="button">
                            <i class="bi bi-check2-square me-1 text-warning"></i> Tasks ({{ $case->tasks->count() }})
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-0">
                <div class="tab-content" id="caseTabsContent">

                    <!-- Tab 1: Hearings History & Orders -->
                    <div class="tab-pane fade show active" id="hearings-pane" role="tabpanel">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                            <span class="text-muted small">Sequential history of court appearances, arguments & orders</span>
                            <a href="{{ route('hearings.create', ['case_id' => $case->id]) }}" class="btn btn-sm btn-danger">
                                <i class="bi bi-plus-lg me-1"></i> Schedule Hearing
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Purpose of Listing</th>
                                        <th>Proceedings / Orders Passed</th>
                                        <th>Next Date</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($case->hearings as $hearing)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold text-dark">{{ $hearing->hearing_date->format('d M Y') }}</div>
                                                <small class="text-muted">
                                                    {{ $hearing->hearing_time ? \Carbon\Carbon::parse($hearing->hearing_time)->format('h:i A') : 'Court Hours' }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="fw-medium text-dark">{{ $hearing->purpose }}</span>
                                                @if($hearing->attended_by)
                                                    <div class="text-muted small">Appeared: {{ $hearing->attended_by }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($hearing->summary_of_proceedings)
                                                    <div class="small text-secondary">{{ Str::limit($hearing->summary_of_proceedings, 80) }}</div>
                                                @endif
                                                @if($hearing->order_details)
                                                    <div class="small text-danger fw-semibold"><i class="bi bi-file-earmark-ruled me-1"></i> Order: {{ Str::limit($hearing->order_details, 60) }}</div>
                                                @endif
                                                @if(!$hearing->summary_of_proceedings && !$hearing->order_details)
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($hearing->next_hearing_date)
                                                    <span class="badge bg-danger-subtle text-danger">
                                                        {{ $hearing->next_hearing_date->format('d M Y') }}
                                                    </span>
                                                    @if($hearing->next_hearing_purpose)
                                                        <div class="text-muted small" style="font-size: 11px;">{{ $hearing->next_hearing_purpose }}</div>
                                                    @endif
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($hearing->status === 'scheduled')
                                                    <span class="badge bg-warning-subtle text-warning">Scheduled</span>
                                                @elseif($hearing->status === 'concluded')
                                                    <span class="badge bg-success-subtle text-success">Concluded</span>
                                                @elseif($hearing->status === 'adjourned')
                                                    <span class="badge bg-info-subtle text-info">Adjourned</span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($hearing->status) }}</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('hearings.edit', $hearing->id) }}" class="btn btn-outline-secondary py-0 px-2" title="Edit Proceedings">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('hearings.destroy', $hearing->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove hearing record?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger py-0 px-2">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                No hearings recorded yet. Click "Schedule Hearing" to add first listing.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 2: Case Documents -->
                    <div class="tab-pane fade" id="docs-pane" role="tabpanel">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                            <span class="text-muted small">Pleadings, Vakalatnama, Court Orders, and Evidence Files</span>
                            <a href="{{ route('documents.create', ['case_id' => $case->id, 'client_id' => $case->client_id]) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-upload me-1"></i> Upload File
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Document Title</th>
                                        <th>Category</th>
                                        <th>File Size</th>
                                        <th>Uploaded On</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($case->documents as $doc)
                                        <tr>
                                            <td>
                                                <i class="bi {{ $doc->icon }} me-2 fs-6"></i>
                                                <span class="fw-medium text-dark">{{ $doc->title }}</span>
                                                <div class="text-muted small">{{ $doc->file_name }}</div>
                                            </td>
                                            <td><span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($doc->category) }}</span></td>
                                            <td>{{ $doc->formatted_size }}</td>
                                            <td>{{ $doc->created_at->format('d M Y') }}</td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('documents.preview', $doc->id) }}" target="_blank" class="btn btn-outline-secondary py-0 px-2" title="Preview">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('documents.download', $doc->id) }}" class="btn btn-outline-secondary py-0 px-2" title="Download">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                    <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete document?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger py-0 px-2">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No documents uploaded for this case yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 3: Case Financials -->
                    <div class="tab-pane fade" id="financials-pane" role="tabpanel">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                            <div>
                                <span class="fw-semibold">Case Invoices & Payments</span>
                                <span class="text-muted small ms-2">Agreed Fee: {{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($case->total_agreed_fee, 2) }}</span>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('invoices.create', ['case_id' => $case->id, 'client_id' => $case->client_id]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-receipt me-1"></i> New Invoice
                                </a>
                                <a href="{{ route('payments.create', ['case_id' => $case->id, 'client_id' => $case->client_id]) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-cash me-1"></i> Collect Payment
                                </a>
                            </div>
                        </div>

                        <!-- Invoices list -->
                        <div class="p-3">
                            <h6 class="fw-bold text-secondary small text-uppercase mb-2">Invoices Raised</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Invoice #</th>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th class="text-end">Amount</th>
                                            <th class="text-end">Balance</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($case->invoices as $inv)
                                            <tr>
                                                <td class="fw-semibold"><a href="{{ route('invoices.show', $inv->id) }}">{{ $inv->invoice_number }}</a></td>
                                                <td>{{ $inv->invoice_date->format('d M Y') }}</td>
                                                <td>{{ $inv->title }}</td>
                                                <td class="text-end fw-semibold">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($inv->total_amount, 2) }}</td>
                                                <td class="text-end text-danger fw-semibold">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($inv->balance_amount, 2) }}</td>
                                                <td>
                                                    <span class="badge {{ $inv->status === 'paid' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                                        {{ ucfirst($inv->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center py-2 text-muted">No invoices generated for this case.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Payments Received -->
                            <h6 class="fw-bold text-secondary small text-uppercase mb-2">Payments Received</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Receipt #</th>
                                            <th>Date</th>
                                            <th>Method</th>
                                            <th>Reference</th>
                                            <th class="text-end">Amount</th>
                                            <th class="text-end">Print Receipt</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($case->payments as $pmt)
                                            <tr>
                                                <td class="fw-semibold">{{ $pmt->payment_number }}</td>
                                                <td>{{ $pmt->payment_date->format('d M Y') }}</td>
                                                <td><span class="badge bg-light text-dark border">{{ strtoupper($pmt->payment_method) }}</span></td>
                                                <td>{{ $pmt->transaction_reference ?: '—' }}</td>
                                                <td class="text-end fw-bold text-success">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($pmt->amount, 2) }}</td>
                                                <td class="text-end">
                                                    <a href="{{ route('payments.receipt', $pmt->id) }}" class="btn btn-sm btn-outline-secondary py-0 px-2">
                                                        <i class="bi bi-printer"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center py-2 text-muted">No payments logged yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Case Expenses -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-secondary small text-uppercase mb-0">Case Out-of-Pocket Expenses</h6>
                                <a href="{{ route('expenses.create', ['case_id' => $case->id]) }}" class="btn btn-sm btn-outline-secondary py-0 px-2">
                                    <i class="bi bi-plus"></i> Add Expense
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Expense #</th>
                                            <th>Date</th>
                                            <th>Category</th>
                                            <th>Payee</th>
                                            <th class="text-end">Amount</th>
                                            <th>Billable</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($case->expenses as $exp)
                                            <tr>
                                                <td class="fw-semibold">{{ $exp->expense_number }}</td>
                                                <td>{{ $exp->expense_date->format('d M Y') }}</td>
                                                <td><span class="badge bg-secondary-subtle text-secondary">{{ ucfirst(str_replace('_', ' ', $exp->category)) }}</span></td>
                                                <td>{{ $exp->vendor_or_payee ?: '—' }}</td>
                                                <td class="text-end fw-semibold text-danger">{{ \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol()) }}{{ number_format($exp->amount, 2) }}</td>
                                                <td>
                                                    <span class="badge {{ $exp->is_billable ? 'bg-primary-subtle text-primary' : 'bg-light text-muted' }}">
                                                        {{ $exp->is_billable ? 'Billable' : 'Firm' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center py-2 text-muted">No expenses recorded for this case.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 4: Tasks -->
                    <div class="tab-pane fade" id="tasks-pane" role="tabpanel">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                            <span class="text-muted small">Tasks & Reminders</span>
                            <a href="{{ route('tasks.create', ['case_id' => $case->id, 'client_id' => $case->client_id]) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-lg me-1"></i> Add Task
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Task</th>
                                        <th>Assigned To</th>
                                        <th>Due Date</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($case->tasks as $task)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $task->title }}</div>
                                                @if($task->description)
                                                    <small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $task->assignedUser->name ?? 'Unassigned' }}</td>
                                            <td>{{ $task->due_date->format('d M Y') }}</td>
                                            <td><span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($task->priority) }}</span></td>
                                            <td>
                                                <span class="badge {{ $task->status === 'completed' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                                    {{ ucfirst($task->status) }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-light border py-0 px-2">
                                                        {{ $task->status === 'completed' ? 'Reopen' : 'Done' }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center py-4 text-muted">No tasks created for this case.</td></tr>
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
