@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
<div class="mb-3">
    <a href="{{ route('tasks.index') }}" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to Tasks
    </a>
    <h1 class="page-title mt-1">Create New Task</h1>
</div>

<div class="card">
    <div class="card-header">Task Information</div>
    <div class="card-body">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            @if(request()->has('redirect_to_case'))
                <input type="hidden" name="redirect_to_case" value="1">
            @endif

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="form-label">Task Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Draft Rejoinder to Respondent's Reply">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Priority <span class="text-danger">*</span></label>
                    <select name="priority" class="form-select" required>
                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Associated Case</label>
                    <select name="case_id" class="form-select">
                        <option value="">None / General Task</option>
                        @foreach($cases as $case)
                            <option value="{{ $case->id }}" {{ (old('case_id', $selectedCaseId) == $case->id) ? 'selected' : '' }}>
                                {{ $case->case_number }} - {{ $case->case_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Associated Client</label>
                    <select name="client_id" class="form-select">
                        <option value="">None / Auto from Case</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ (old('client_id', $selectedClientId) == $client->id) ? 'selected' : '' }}>
                                {{ $client->name }} ({{ $client->client_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Due Date <span class="text-danger">*</span></label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Due Time</label>
                    <input type="time" name="due_time" class="form-control" value="{{ old('due_time') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Assigned Advocate / Staff</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">Unassigned</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ (old('assigned_to', auth()->id()) == $user->id) ? 'selected' : '' }}>
                                {{ $user->name }} ({{ ucfirst($user->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-8">
                    <label class="form-label">Task Instructions / Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Actionable steps, legal citations, or points to research...">{{ old('description') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-light border">Cancel</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-check2 me-1"></i> Save Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
