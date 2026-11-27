<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\User;
use App\Models\ActivityLog;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['legalCase', 'client', 'assignedUser']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default show pending & in_progress
            if (!$request->has('all')) {
                $query->whereIn('status', ['pending', 'in_progress']);
            }
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $tasks = $query->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
            ->orderBy('due_date', 'asc')
            ->paginate(15)
            ->withQueryString();

        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $users = User::where('status', 'active')->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'cases', 'clients', 'users'));
    }

    public function create(Request $request)
    {
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $users = User::where('status', 'active')->orderBy('name')->get();
        $selectedCaseId = $request->query('case_id');
        $selectedClientId = $request->query('client_id');

        return view('tasks.create', compact('cases', 'clients', 'users', 'selectedCaseId', 'selectedClientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'case_id' => ['nullable', 'exists:cases,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'status' => ['required', 'in:pending,in_progress,completed,cancelled'],
            'reminder_at' => ['nullable', 'date'],
        ]);

        if (empty($validated['client_id']) && !empty($validated['case_id'])) {
            $case = LegalCase::find($validated['case_id']);
            if ($case) {
                $validated['client_id'] = $case->client_id;
            }
        }

        $task = Task::create($validated);

        ActivityLog::record('task_created', "Task created: {$task->title} (Due: {$task->due_date->format('d M Y')})", $task->legalCase);

        if ($request->has('redirect_to_case') && $task->case_id) {
            return redirect()->route('cases.show', $task->case_id)->with('success', 'Task added to case.');
        }

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $users = User::where('status', 'active')->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'cases', 'clients', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'case_id' => ['nullable', 'exists:cases,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'status' => ['required', 'in:pending,in_progress,completed,cancelled'],
            'reminder_at' => ['nullable', 'date'],
        ]);

        if ($validated['status'] === 'completed' && $task->status !== 'completed') {
            $validated['completed_at'] = now();
        } elseif ($validated['status'] !== 'completed') {
            $validated['completed_at'] = null;
        }

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function toggle(Task $task)
    {
        $newStatus = $task->status === 'completed' ? 'pending' : 'completed';
        $task->update([
            'status' => $newStatus,
            'completed_at' => $newStatus === 'completed' ? now() : null,
        ]);

        return back()->with('success', "Task marked as {$newStatus}.");
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Task deleted successfully.');
    }
}
