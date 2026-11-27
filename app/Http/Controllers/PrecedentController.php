<?php

namespace App\Http\Controllers;

use App\Models\LegalPrecedent;
use App\Services\AwsJudgmentSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PrecedentController extends Controller
{
    public function index(Request $request)
    {
        $query = LegalPrecedent::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('case_title', 'LIKE', "%{$search}%")
                  ->orWhere('issue_summary', 'LIKE', "%{$search}%")
                  ->orWhere('case_number', 'LIKE', "%{$search}%")
                  ->orWhere('citation', 'LIKE', "%{$search}%")
                  ->orWhere('judges', 'LIKE', "%{$search}%")
                  ->orWhere('cnr_number', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        if ($request->filled('case_type')) {
            $query->where('case_type', $request->case_type);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('disposal')) {
            $query->where('disposal_nature', 'LIKE', "%{$request->disposal}%");
        }

        if ($request->filled('judge')) {
            $query->where('judges', 'LIKE', '%' . trim($request->judge) . '%');
        }

        if ($request->boolean('bookmarked')) {
            $query->where('is_bookmarked', true);
        }

        $precedents = $query->orderBy('decision_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        $courtDirectory = AwsJudgmentSyncService::getCourtDirectory();

        $years = LegalPrecedent::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');
        if ($years->isEmpty()) {
            $years = collect(range(2025, 2020));
        }

        // Show all 26 States / Courts from the directory in the search filter
        $states = collect($courtDirectory)->pluck('state', 'state')->values();

        // Standard case types + any custom ones in DB
        $standardTypes = collect([
            'Criminal Appeal',
            'Civil Appeal',
            'Writ Petition',
            'Bail Application',
            'Criminal Revision',
            'Special Leave Petition (SLP)',
            'Civil First/Second Appeal',
            'Matrimonial / Family',
            'Arbitration',
            'Contempt Petition',
            'General / Miscellaneous',
        ]);
        $dbTypes = LegalPrecedent::whereNotNull('case_type')->select('case_type')->distinct()->pluck('case_type');
        $caseTypes = $standardTypes->merge($dbTypes)->unique()->values();

        $totalCount = LegalPrecedent::count();
        $bookmarkedCount = LegalPrecedent::where('is_bookmarked', true)->count();

        return view('precedents.index', compact(
            'precedents',
            'years',
            'states',
            'caseTypes',
            'courtDirectory',
            'totalCount',
            'bookmarkedCount'
        ));
    }

    public function show(LegalPrecedent $precedent)
    {
        return view('precedents.show', compact('precedent'));
    }

    public function pdf(LegalPrecedent $precedent)
    {
        if (!$precedent->pdf_url) {
            return back()->with('error', 'No PDF URL available for this judgment.');
        }

        $response = Http::timeout(30)->get($precedent->pdf_url);

        if (!$response->successful()) {
            return back()->with('error', 'Unable to fetch judgment PDF from AWS Open Data S3.');
        }

        $filename = ($precedent->s3_path ?: 'judgment') . '.pdf';

        return response($response->body(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function toggleBookmark(LegalPrecedent $precedent)
    {
        $precedent->update(['is_bookmarked' => !$precedent->is_bookmarked]);
        $msg = $precedent->is_bookmarked ? 'Precedent bookmarked for case strategy.' : 'Removed from bookmarks.';

        return back()->with('success', $msg);
    }

    public function sync(Request $request, AwsJudgmentSyncService $syncService)
    {
        $validated = $request->validate([
            'court_code' => ['required', 'string', 'max:30'],
            'year' => ['required', 'integer', 'min:1950', 'max:2026'],
            'limit' => ['required', 'integer', 'min:5', 'max:50'],
            'case_type' => ['nullable', 'string', 'max:60'],
            'keyword' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $result = $syncService->sync(
                $validated['court_code'],
                (int) $validated['year'],
                (int) $validated['limit'],
                $validated['case_type'] ?: null,
                $validated['keyword'] ?: null
            );

            $directory = AwsJudgmentSyncService::getCourtDirectory();
            $courtInfo = $directory[$validated['court_code']] ?? ['name' => $validated['court_code'], 'state' => null];

            if ($result['synced'] > 0) {
                if (isset($result['matched_keyword']) && $result['matched_keyword'] === false && !empty($validated['keyword'])) {
                    $msg = "Downloaded {$result['synced']} latest judgments from {$courtInfo['name']} ({$validated['year']}). No exact match in scanned sample for '{$validated['keyword']}', so latest judgments were indexed.";
                    return redirect()->route('precedents.index', array_filter([
                        'year' => $validated['year'],
                        'state' => $courtInfo['state'],
                    ]))->with('success', $msg);
                }

                return redirect()->route('precedents.index', array_filter([
                    'year' => $validated['year'],
                    'state' => $courtInfo['state'],
                    'search' => $validated['keyword'] ?: null,
                    'case_type' => $validated['case_type'] ?: null,
                ]))->with('success', "Downloaded {$result['synced']} judgments from {$courtInfo['name']} ({$validated['year']}).");
            }

            return redirect()->route('precedents.index', array_filter([
                'year' => $validated['year'],
                'state' => $courtInfo['state'],
            ]))->with('error', "No judgments found for {$courtInfo['name']} in {$validated['year']}. Please try another year.");
        } catch (\Exception $e) {
            return back()->with('error', 'Sync error: ' . $e->getMessage());
        }
    }
}
