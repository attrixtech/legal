<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hearing;
use App\Models\LegalCase;
use App\Models\ActivityLog;
use Carbon\Carbon;

class HearingController extends Controller
{
    public function index(Request $request)
    {
        $query = Hearing::with(['legalCase.client', 'legalCase.court', 'legalCase.category']);

        $tab = $request->query('tab', 'upcoming');

        if ($tab === 'today') {
            $query->whereDate('hearing_date', Carbon::today());
        } elseif ($tab === 'upcoming') {
            $query->where('hearing_date', '>=', Carbon::today()->toDateString())
                  ->where('status', 'scheduled');
        } elseif ($tab === 'past') {
            $query->where('hearing_date', '<', Carbon::today()->toDateString());
        } elseif ($tab === 'all') {
            // all
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('purpose', 'LIKE', "%{$search}%")
                  ->orWhere('court_room', 'LIKE', "%{$search}%")
                  ->orWhere('judge_name', 'LIKE', "%{$search}%")
                  ->orWhereHas('legalCase', function ($cq) use ($search) {
                      $cq->where('case_number', 'LIKE', "%{$search}%")
                         ->orWhere('case_title', 'LIKE', "%{$search}%")
                         ->orWhere('registration_number', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('hearing_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('hearing_date', '<=', $request->date_to);
        }

        $hearings = $query->orderBy('hearing_date', $tab === 'past' ? 'desc' : 'asc')
            ->orderBy('hearing_time', 'asc')
            ->paginate(15)
            ->withQueryString();

        $todayCount = Hearing::whereDate('hearing_date', Carbon::today())->count();
        $upcomingCount = Hearing::where('hearing_date', '>=', Carbon::today()->toDateString())
            ->where('status', 'scheduled')->count();

        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();

        return view('hearings.index', compact('hearings', 'tab', 'todayCount', 'upcomingCount', 'cases'));
    }

    public function create(Request $request)
    {
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $selectedCaseId = $request->query('case_id');
        $prefillCase = $selectedCaseId ? LegalCase::find($selectedCaseId) : null;

        return view('hearings.create', compact('cases', 'selectedCaseId', 'prefillCase'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'hearing_date' => ['required', 'date'],
            'hearing_time' => ['nullable'],
            'court_room' => ['nullable', 'string', 'max:80'],
            'judge_name' => ['nullable', 'string', 'max:150'],
            'purpose' => ['required', 'string', 'max:200'],
            'summary_of_proceedings' => ['nullable', 'string'],
            'order_details' => ['nullable', 'string'],
            'next_hearing_date' => ['nullable', 'date'],
            'next_hearing_purpose' => ['nullable', 'string', 'max:200'],
            'attended_by' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:scheduled,adjourned,passed_over,concluded,cancelled'],
        ]);

        $hearing = Hearing::create($validated);

        ActivityLog::record(
            'hearing_scheduled',
            "Hearing scheduled for {$hearing->legalCase->case_number} on {$hearing->hearing_date->format('d M Y')} - {$hearing->purpose}",
            $hearing->legalCase
        );

        if ($request->has('redirect_to_case')) {
            return redirect()->route('cases.show', $hearing->case_id)
                ->with('success', 'Hearing recorded successfully.');
        }

        return redirect()->route('hearings.index', ['tab' => 'upcoming'])
            ->with('success', 'Hearing scheduled successfully.');
    }

    public function edit(Hearing $hearing)
    {
        $hearing->load('legalCase');
        return view('hearings.edit', compact('hearing'));
    }

    public function update(Request $request, Hearing $hearing)
    {
        $validated = $request->validate([
            'hearing_date' => ['required', 'date'],
            'hearing_time' => ['nullable'],
            'court_room' => ['nullable', 'string', 'max:80'],
            'judge_name' => ['nullable', 'string', 'max:150'],
            'purpose' => ['required', 'string', 'max:200'],
            'summary_of_proceedings' => ['nullable', 'string'],
            'order_details' => ['nullable', 'string'],
            'next_hearing_date' => ['nullable', 'date'],
            'next_hearing_purpose' => ['nullable', 'string', 'max:200'],
            'attended_by' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:scheduled,adjourned,passed_over,concluded,cancelled'],
        ]);

        $hearing->update($validated);

        ActivityLog::record(
            'hearing_updated',
            "Hearing updated for {$hearing->legalCase->case_number} on {$hearing->hearing_date->format('d M Y')}",
            $hearing->legalCase
        );

        return redirect()->route('cases.show', $hearing->case_id)
            ->with('success', 'Hearing proceedings updated successfully.');
    }

    public function destroy(Hearing $hearing)
    {
        $caseId = $hearing->case_id;
        $case = $hearing->legalCase;
        $hearing->delete();

        // Update case next_hearing_date
        $upcoming = Hearing::where('case_id', $caseId)
            ->where('hearing_date', '>=', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('hearing_date', 'asc')
            ->first();

        if ($case) {
            $case->update(['next_hearing_date' => $upcoming ? $upcoming->hearing_date : null]);
        }

        return back()->with('success', 'Hearing removed.');
    }
}
