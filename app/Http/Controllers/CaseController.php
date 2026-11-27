<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\Court;
use App\Models\CaseCategory;
use App\Models\ActivityLog;
use App\Models\Document;
use Illuminate\Support\Facades\DB;

class CaseController extends Controller
{
    public function index(Request $request)
    {
        $query = LegalCase::with(['client', 'category', 'court']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('case_number', 'LIKE', "%{$search}%")
                  ->orWhere('case_title', 'LIKE', "%{$search}%")
                  ->orWhere('registration_number', 'LIKE', "%{$search}%")
                  ->orWhere('cnr_number', 'LIKE', "%{$search}%")
                  ->orWhere('plaintiff', 'LIKE', "%{$search}%")
                  ->orWhere('defendant', 'LIKE', "%{$search}%")
                  ->orWhere('opposite_party_advocate', 'LIKE', "%{$search}%")
                  ->orWhereHas('client', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', "%{$search}%")->orWhere('phone', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('case_category_id', $request->category_id);
        }

        if ($request->filled('court_id')) {
            $query->where('court_id', $request->court_id);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $cases = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $categories = CaseCategory::orderBy('name')->get();
        $courts = Court::where('is_active', true)->orderBy('name')->get();

        return view('cases.index', compact('cases', 'categories', 'courts'));
    }

    public function create(Request $request)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $categories = CaseCategory::orderBy('name')->get();
        $courts = Court::where('is_active', true)->orderBy('name')->get();
        $selectedClientId = $request->query('client_id');
        $suggestedCaseNumber = LegalCase::generateCaseNumber();

        return view('cases.create', compact('clients', 'categories', 'courts', 'selectedClientId', 'suggestedCaseNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_title' => ['required', 'string', 'max:255'],
            'client_id' => ['required', 'exists:clients,id'],
            'case_category_id' => ['nullable', 'exists:case_categories,id'],
            'court_id' => ['nullable', 'exists:courts,id'],
            'court_name' => ['nullable', 'string', 'max:150'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'cnr_number' => ['nullable', 'string', 'max:50'],
            'plaintiff' => ['nullable', 'string', 'max:200'],
            'defendant' => ['nullable', 'string', 'max:200'],
            'opposite_party_advocate' => ['nullable', 'string', 'max:150'],
            'judge_name' => ['nullable', 'string', 'max:150'],
            'filing_date' => ['nullable', 'date'],
            'next_hearing_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pre_filing,active,hearing,evidence,arguments,order_reserved,disposed,appealed,closed'],
            'stage' => ['nullable', 'string', 'max:100'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'total_agreed_fee' => ['nullable', 'numeric', 'min:0'],
            'act_sections' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'relief_sought' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'max:20480', 'mimes:pdf,doc,docx,jpg,jpeg,png,txt,zip'],
        ]);

        $validated['case_number'] = LegalCase::generateCaseNumber();
        $validated['total_agreed_fee'] = $validated['total_agreed_fee'] ?? 0;

        DB::beginTransaction();
        try {
            $case = LegalCase::create($validated);

            // Handle optional initial attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $size = $file->getSize();
                    $path = $file->store('case_documents', 'public');

                    Document::create([
                        'title' => pathinfo($originalName, PATHINFO_FILENAME),
                        'file_name' => $originalName,
                        'file_path' => $path,
                        'file_size' => $size,
                        'file_extension' => $extension,
                        'category' => 'pleading',
                        'case_id' => $case->id,
                        'client_id' => $case->client_id,
                        'uploaded_by' => auth()->id(),
                    ]);
                }
            }

            ActivityLog::record('created', "New case initiated: {$case->case_title} ({$case->case_number})", $case);
            DB::commit();

            return redirect()->route('cases.show', $case->id)
                ->with('success', 'Case file created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating case: ' . $e->getMessage());
        }
    }

    public function show(LegalCase $case)
    {
        $case->load([
            'client',
            'category',
            'court',
            'hearings' => function ($q) {
                $q->orderBy('hearing_date', 'desc');
            },
            'documents.uploader',
            'tasks.assignedUser',
            'invoices.payments',
            'payments.recipient',
            'expenses.creator',
            'appointments'
        ]);

        $allCourts = Court::where('is_active', true)->orderBy('name')->get();

        return view('cases.show', compact('case', 'allCourts'));
    }

    public function edit(LegalCase $case)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $categories = CaseCategory::orderBy('name')->get();
        $courts = Court::where('is_active', true)->orderBy('name')->get();

        return view('cases.edit', compact('case', 'clients', 'categories', 'courts'));
    }

    public function update(Request $request, LegalCase $case)
    {
        $validated = $request->validate([
            'case_title' => ['required', 'string', 'max:255'],
            'client_id' => ['required', 'exists:clients,id'],
            'case_category_id' => ['nullable', 'exists:case_categories,id'],
            'court_id' => ['nullable', 'exists:courts,id'],
            'court_name' => ['nullable', 'string', 'max:150'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'cnr_number' => ['nullable', 'string', 'max:50'],
            'plaintiff' => ['nullable', 'string', 'max:200'],
            'defendant' => ['nullable', 'string', 'max:200'],
            'opposite_party_advocate' => ['nullable', 'string', 'max:150'],
            'judge_name' => ['nullable', 'string', 'max:150'],
            'filing_date' => ['nullable', 'date'],
            'next_hearing_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pre_filing,active,hearing,evidence,arguments,order_reserved,disposed,appealed,closed'],
            'stage' => ['nullable', 'string', 'max:100'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'total_agreed_fee' => ['nullable', 'numeric', 'min:0'],
            'act_sections' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'relief_sought' => ['nullable', 'string'],
        ]);

        $oldStatus = $case->status;
        $case->update($validated);

        if ($oldStatus !== $case->status) {
            ActivityLog::record('status_changed', "Case {$case->case_number} status changed from {$oldStatus} to {$case->status}", $case);
        } else {
            ActivityLog::record('updated', "Case {$case->case_number} details updated", $case);
        }

        return redirect()->route('cases.show', $case->id)
            ->with('success', 'Case updated successfully.');
    }

    public function updateStatus(Request $request, LegalCase $case)
    {
        $request->validate([
            'status' => ['required', 'in:pre_filing,active,hearing,evidence,arguments,order_reserved,disposed,appealed,closed'],
            'stage' => ['nullable', 'string', 'max:100'],
        ]);

        $oldStatus = $case->status;
        $case->update([
            'status' => $request->status,
            'stage' => $request->stage ?? $case->stage,
        ]);

        ActivityLog::record('status_changed', "Case {$case->case_number} status transitioned to {$case->status}", $case);

        return back()->with('success', "Case status updated to {$case->status}.");
    }

    public function destroy(LegalCase $case)
    {
        $caseNum = $case->case_number;
        $case->delete();

        ActivityLog::record('deleted', "Case {$caseNum} archived/deleted", $case);

        return redirect()->route('cases.index')
            ->with('success', "Case {$caseNum} was deleted successfully.");
    }
}
