@extends('layouts.app')

@section('title', 'Client Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Client Management</h1>
        <div class="text-muted small">Manage individual, corporate, and organizational clients</div>
    </div>
    <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-person-plus me-1"></i> Register New Client
    </a>
</div>

<!-- Filter Bar -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('clients.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by client name, code, phone, email..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Client Types</option>
                    <option value="individual" {{ request('type') == 'individual' ? 'selected' : '' }}>Individual</option>
                    <option value="corporate" {{ request('type') == 'corporate' ? 'selected' : '' }}>Corporate</option>
                    <option value="organization" {{ request('type') == 'organization' ? 'selected' : '' }}>Organization</option>
                    <option value="government" {{ request('type') == 'government' ? 'selected' : '' }}>Government</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                @if(request()->anyFilled(['search', 'type', 'status']))
                    <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Clients Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Client Details</th>
                        <th>Type</th>
                        <th>Contact</th>
                        <th>City / Address</th>
                        <th class="text-center">Cases</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>
                                <span class="badge bg-light text-secondary border fw-mono">
                                    {{ $client->client_code }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('clients.show', $client->id) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $client->name }}
                                </a>
                                @if($client->company_name)
                                    <div class="text-muted small"><i class="bi bi-building me-1"></i> {{ $client->company_name }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($client->client_type) }}</span>
                            </td>
                            <td>
                                <div><i class="bi bi-telephone text-muted me-1"></i> {{ $client->phone }}</div>
                                @if($client->email)
                                    <div class="text-muted small"><i class="bi bi-envelope text-muted me-1"></i> {{ $client->email }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $client->city ?: 'N/A' }}</div>
                                @if($client->state)
                                    <small class="text-muted">{{ $client->state }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary fw-bold">
                                    {{ $client->cases_count }}
                                </span>
                            </td>
                            <td>
                                @if($client->status === 'active')
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('clients.show', $client->id) }}" class="btn btn-outline-secondary py-1 px-2" title="View Profile">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-outline-secondary py-1 px-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('clients.destroy', $client->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this client profile?')">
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
                                No clients found matching your query.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($clients->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $clients->links() }}
        </div>
    @endif
</div>
@endsection
