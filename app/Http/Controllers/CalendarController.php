<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hearing;
use App\Models\Task;
use App\Models\Appointment;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) ($request->query('year') ?? Carbon::now()->year);
        $month = (int) ($request->query('month') ?? Carbon::now()->month);

        $currentDate = Carbon::createFromDate($year, $month, 1);
        $startOfMonth = $currentDate->copy()->startOfMonth();
        $endOfMonth = $currentDate->copy()->endOfMonth();

        $prevDate = $currentDate->copy()->subMonth();
        $nextDate = $currentDate->copy()->addMonth();

        // Fetch Hearings for this month
        $hearings = Hearing::with(['legalCase.client'])
            ->whereBetween('hearing_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get();

        // Fetch Tasks due this month
        $tasks = Task::with(['legalCase', 'assignedUser'])
            ->whereBetween('due_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get();

        // Fetch Appointments this month
        $appointments = Appointment::with(['client', 'legalCase'])
            ->whereBetween('appointment_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get();

        // Group by day string 'Y-m-d'
        $eventsByDate = [];

        foreach ($hearings as $hearing) {
            $d = $hearing->hearing_date->format('Y-m-d');
            $eventsByDate[$d][] = [
                'type' => 'hearing',
                'title' => ($hearing->legalCase ? $hearing->legalCase->case_number . ' - ' : '') . $hearing->purpose,
                'time' => $hearing->hearing_time ? Carbon::parse($hearing->hearing_time)->format('h:i A') : 'Court Hours',
                'badge' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icon' => 'bi-hammer',
                'link' => route('cases.show', $hearing->case_id),
                'meta' => $hearing->legalCase ? $hearing->legalCase->case_title : '',
            ];
        }

        foreach ($tasks as $task) {
            $d = $task->due_date->format('Y-m-d');
            $eventsByDate[$d][] = [
                'type' => 'task',
                'title' => 'Task: ' . $task->title,
                'time' => $task->due_time ? Carbon::parse($task->due_time)->format('h:i A') : 'Due Today',
                'badge' => $task->status === 'completed'
                    ? 'bg-success-subtle text-success border border-success-subtle'
                    : 'bg-warning-subtle text-warning border border-warning-subtle',
                'icon' => 'bi-check2-square',
                'link' => route('tasks.index', ['search' => $task->title]),
                'meta' => ucfirst($task->priority) . ' priority',
            ];
        }

        foreach ($appointments as $appointment) {
            $d = $appointment->appointment_date->format('Y-m-d');
            $eventsByDate[$d][] = [
                'type' => 'appointment',
                'title' => 'Meeting: ' . $appointment->title,
                'time' => $appointment->start_time ? Carbon::parse($appointment->start_time)->format('h:i A') : 'Appointment',
                'badge' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icon' => 'bi-calendar-event',
                'link' => '#',
                'meta' => $appointment->client_name ?: ($appointment->client ? $appointment->client->name : ''),
            ];
        }

        // Build days grid
        // Day of week: 0 (Sunday) to 6 (Saturday)
        $startDayOfWeek = $startOfMonth->dayOfWeek; // 0=Sunday
        $daysInMonth = $startOfMonth->daysInMonth;

        return view('calendar.index', compact(
            'year',
            'month',
            'currentDate',
            'prevDate',
            'nextDate',
            'startDayOfWeek',
            'daysInMonth',
            'eventsByDate'
        ));
    }
}
