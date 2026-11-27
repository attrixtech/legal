@extends('layouts.app')

@section('title', 'Case Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Case Management</h1>
        <div class="text-muted small">Track and manage active litigation, civil, criminal, and corporate matters</div>
    </div>
    <a href="{{ route('cases.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-folder-plus me-1"></i> New Case File
    </a>
</div>

<!-- Search & Filters -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('cases.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search case #, title, CNR, parties, opposite lawyer..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pre_filing" {{ request('status') == 'pre_filing' ? 'selected' : '' }}>Pre-Filing</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="hearing" {{ request('status') == 'hearing' ? 'selected' : '' }}>Hearing</option>
                    <option value="evidence" {{ request('status') == 'evidence' ? 'selected' : '' }}>Evidence</option>
                    <option value="arguments" {{ request('status') == 'arguments' ? 'selected' : '' }}>Arguments</option>
                    <option value="order_reserved" {{ request('status') == 'order_reserved' ? 'selected' : '' }}>Order Reserved</option>
                    <option value="disposed" {{ request('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="court_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Courts</option>
                    @foreach($courts as $court)
                        <option value="{{ $court->id }}" {{ request('court_id') == $court->id ? 'selected' : '' }}>{{ $court->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                @if(request()->anyFilled(['search', 'status', 'category_id', 'court_id', 'priority']))
                    <a href="{{ route('cases.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Cases Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Case Number</th>
                        <th>Case Title & Parties</th>
                        <th>Client</th>
                        <th>Court</th>
                        <th>Category</th>
                        <th>Next Hearing</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $case)
                        <tr>
                            <td>
                                <a href="{{ route('cases.show', $case->id) }}" class="fw-semibold text-primary text-decoration-none">
                                    {{ $case->case_number }}
                                </a>
                                @if($case->registration_number)
                                    <div class="text-muted small" style="font-size: 11px;">Reg: {{ $case->registration_number }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium text-dark text-truncate" style="max-width: 250px;">
                                    <a href="{{ route('cases.show', $case->id) }}" class="text-dark text-decoration-none">
                                        {{ $case->case_title }}
                                    </a>
                                </div>
                                <div class="text-muted small" style="font-size: 11px;">
                                    {{ $case->plaintiff ?: 'Petitioner' }} <span class="text-danger fw-semibold">vs</span> {{ $case->defendant ?: 'Respondent' }}
                                </div>
                            </td>
                            <td>
                                @if($case->client)
                                    <a href="{{ route('clients.show', $case->client->id) }}" class="text-decoration-none text-dark">
                                        {{ $case->client->name }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="small">{{ $case->effective_court_name }}</div>
                                @if($case->judge_name)
                                    <small class="text-muted" style="font-size: 10.5px;">Hon. {{ $case->judge_name }}</small>
                                @endif
                            </td>
                            <td>
                                @if($case->category)
                                    <span class="badge" style="background-color: {{ $case->category->color }}20; color: {{ $case->category->color }}; border: 1px solid {{ $case->category->color }}40;">
                                        {{ $case->category->name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">General</span>
                                @endif
                            </td>
                            <td>
                                @if($case->next_hearing_date)
                                    <span class="badge bg-danger-subtle text-danger fw-semibold">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $case->next_hearing_date->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-muted small">Not scheduled</span>
                                @endif
                            </td>
                            <td>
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
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('cases.show', $case->id) }}" class="btn btn-outline-secondary py-1 px-2" title="View Case File">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('cases.edit', $case->id) }}" class="btn btn-outline-secondary py-1 px-2" title="Edit Case">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('cases.destroy', $case->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete case file {{ $case->case_number }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger py-1 px-2" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                No cases found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($cases->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $cases->links() }}
        </div>
    @endif
</div>
@endsection
