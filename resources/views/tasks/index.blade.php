@extends('layouts.app')

@section('title', 'Tasks & Deadlines')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Tasks & Case Deadlines</h1>
        <div class="text-muted small">Manage case preparation, drafting deadlines, notices, and client follow-ups</div>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Task
    </a>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('tasks.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search tasks..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Pending & In Progress</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Only</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="priority" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Priorities</option>
                    <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                @if(request()->anyFilled(['search', 'status', 'priority', 'assigned_to']))
                    <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Task Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 40px;"></th>
                        <th>Task Title & Details</th>
                        <th>Case / Client</th>
                        <th>Assigned To</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr class="{{ $task->status === 'completed' ? 'table-light text-muted' : '' }}">
                            <td class="text-center">
                                <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none">
                                        @if($task->status === 'completed')
                                            <i class="bi bi-check-square-fill text-success fs-6"></i>
                                        @else
                                            <i class="bi bi-square text-secondary fs-6"></i>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="fw-semibold {{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : 'text-dark' }}">
                                    {{ $task->title }}
                                </div>
                                @if($task->description)
                                    <div class="text-muted small">{{ Str::limit($task->description, 70) }}</div>
                                @endif
                            </td>
                            <td>
                                @if($task->legalCase)
                                    <a href="{{ route('cases.show', $task->legalCase->id) }}" class="text-primary text-decoration-none fw-medium">
                                        {{ $task->legalCase->case_number }}
                                    </a>
                                @elseif($task->client)
                                    <a href="{{ route('clients.show', $task->client->id) }}" class="text-dark text-decoration-none">
                                        {{ $task->client->name }}
                                    </a>
                                @else
                                    <span class="text-muted">General Practice</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-person me-1"></i> {{ $task->assignedUser->name ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td>
                                <div class="{{ $task->isOverdue() ? 'text-danger fw-bold' : '' }}">
                                    {{ $task->due_date->format('d M Y') }}
                                    @if($task->isOverdue())
                                        <span class="badge bg-danger ms-1" style="font-size: 9px;">Overdue</span>
                                    @endif
                                </div>
                                @if($task->due_time)
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($task->due_time)->format('h:i A') }}</small>
                                @endif
                            </td>
                            <td>
                                @if($task->priority === 'urgent')
                                    <span class="badge bg-danger">Urgent</span>
                                @elseif($task->priority === 'high')
                                    <span class="badge bg-warning text-dark">High</span>
                                @elseif($task->priority === 'medium')
                                    <span class="badge bg-info-subtle text-info">Medium</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Low</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $task->status === 'completed' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-secondary py-1 px-2">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger py-1 px-2">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No tasks found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tasks->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection
