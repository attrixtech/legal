<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\ActivityLog;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'case_id' => ['nullable', 'exists:cases,id'],
            'appointment_date' => ['required', 'date'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'location' => ['nullable', 'string', 'max:150'],
            'type' => ['required', 'in:consultation,case_discussion,court_prep,general_meeting'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['status'] = 'scheduled';
        $validated['created_by'] = auth()->id();

        if (empty($validated['client_name']) && !empty($validated['client_id'])) {
            $client = Client::find($validated['client_id']);
            if ($client) {
                $validated['client_name'] = $client->name;
            }
        }

        $appointment = Appointment::create($validated);

        ActivityLog::record('appointment_scheduled', "Appointment scheduled: {$appointment->title} on {$appointment->appointment_date->format('d M Y')}", $appointment);

        return back()->with('success', 'Appointment scheduled successfully.');
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'appointment_date' => ['required', 'date'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'location' => ['nullable', 'string', 'max:150'],
            'type' => ['required', 'in:consultation,case_discussion,court_prep,general_meeting'],
            'status' => ['required', 'in:scheduled,completed,rescheduled,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $appointment->update($validated);

        return back()->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Appointment removed.');
    }
}
