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

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('disposal')) {
            $query->where('disposal_nature', 'LIKE', "%{$request->disposal}%");
        }

        if ($request->boolean('bookmarked')) {
            $query->where('is_bookmarked', true);
        }

        $precedents = $query->orderBy('decision_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        $years = LegalPrecedent::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $totalCount = LegalPrecedent::count();
        $bookmarkedCount = LegalPrecedent::where('is_bookmarked', true)->count();

        return view('precedents.index', compact('precedents', 'years', 'totalCount', 'bookmarkedCount'));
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
            'year' => ['required', 'integer', 'min:1950', 'max:2026'],
            'limit' => ['required', 'integer', 'min:5', 'max:50'],
        ]);

        try {
            $result = $syncService->syncSupremeCourt((int) $validated['year'], (int) $validated['limit']);
            return redirect()->route('precedents.index', ['year' => $validated['year']])
                ->with('success', "Synced {$result['synced']} Supreme Court judgments for {$validated['year']} from AWS Open Data.");
        } catch (\Exception $e) {
            return back()->with('error', 'Sync error: ' . $e->getMessage());
        }
    }
}
