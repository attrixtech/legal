<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with(['legalCase', 'client', 'uploader']);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('case_id')) {
            $query->where('case_id', $request->case_id);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('file_name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $documents = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $clients = Client::where('status', 'active')->orderBy('name')->get();

        return view('documents.index', compact('documents', 'cases', 'clients'));
    }

    public function create(Request $request)
    {
        $cases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->orderBy('case_title')->get();
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $selectedCaseId = $request->query('case_id');
        $selectedClientId = $request->query('client_id');

        return view('documents.create', compact('cases', 'clients', 'selectedCaseId', 'selectedClientId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'document_file' => ['required', 'file', 'max:25600', 'mimes:pdf,doc,docx,xls,xlsx,csv,jpg,jpeg,png,webp,txt,zip'],
            'category' => ['required', 'in:pleading,petition,evidence,court_order,vakalatnama,client_kyc,agreement,affidavit,misc'],
            'case_id' => ['nullable', 'exists:cases,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'description' => ['nullable', 'string'],
            'is_confidential' => ['nullable', 'boolean'],
        ]);

        $file = $request->file('document_file');
        $origName = $file->getClientOriginalName();
        $ext = $file->getClientOriginalExtension();
        $size = $file->getSize();
        $path = $file->store('legal_documents', 'public');

        $clientId = $request->client_id;
        if (empty($clientId) && !empty($request->case_id)) {
            $c = LegalCase::find($request->case_id);
            if ($c) {
                $clientId = $c->client_id;
            }
        }

        $doc = Document::create([
            'title' => $request->title,
            'file_name' => $origName,
            'file_path' => $path,
            'file_size' => $size,
            'file_extension' => strtolower($ext),
            'category' => $request->category,
            'case_id' => $request->case_id,
            'client_id' => $clientId,
            'uploaded_by' => auth()->id(),
            'description' => $request->description,
            'is_confidential' => $request->boolean('is_confidential'),
        ]);

        ActivityLog::record('document_uploaded', "Document uploaded: {$doc->title} ({$origName})", $doc->legalCase ?? $doc->client);

        if ($request->has('redirect_to_case') && $doc->case_id) {
            return redirect()->route('cases.show', $doc->case_id)->with('success', 'Document uploaded to case.');
        }

        return redirect()->route('documents.index')->with('success', 'Document uploaded successfully.');
    }

    public function download(Document $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'File not found on storage.');
        }

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    public function preview(Document $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'File not found on storage.');
        }

        $filePath = Storage::disk('public')->path($document->file_path);
        $mime = Storage::disk('public')->mimeType($document->file_path);

        return response()->file($filePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $document->file_name . '"',
        ]);
    }

    public function destroy(Document $document)
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $title = $document->title;
        $document->delete();

        ActivityLog::record('document_deleted', "Document deleted: {$title}");

        return back()->with('success', 'Document deleted successfully.');
    }
}
