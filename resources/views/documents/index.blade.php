@extends('layouts.app')

@section('title', 'Document Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="page-title">Document Management</h1>
        <div class="text-muted small">Store, categorize, preview, and download legal pleadings, orders, evidence & KYC</div>
    </div>
    <a href="{{ route('documents.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-upload me-1"></i> Upload Document
    </a>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('documents.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search document title, filename..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <option value="pleading" {{ request('category') == 'pleading' ? 'selected' : '' }}>Pleading / Plaint / Written Statement</option>
                    <option value="petition" {{ request('category') == 'petition' ? 'selected' : '' }}>Writ Petition / Application</option>
                    <option value="evidence" {{ request('category') == 'evidence' ? 'selected' : '' }}>Evidence / Exhibits</option>
                    <option value="court_order" {{ request('category') == 'court_order' ? 'selected' : '' }}>Court Order / Certified Judgment</option>
                    <option value="vakalatnama" {{ request('category') == 'vakalatnama' ? 'selected' : '' }}>Vakalatnama / Memo of Appearance</option>
                    <option value="client_kyc" {{ request('category') == 'client_kyc' ? 'selected' : '' }}>Client KYC / ID Proof</option>
                    <option value="agreement" {{ request('category') == 'agreement' ? 'selected' : '' }}>Agreement / Contract</option>
                    <option value="affidavit" {{ request('category') == 'affidavit' ? 'selected' : '' }}>Affidavit</option>
                    <option value="misc" {{ request('category') == 'misc' ? 'selected' : '' }}>Miscellaneous</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="case_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Cases</option>
                    @foreach($cases as $case)
                        <option value="{{ $case->id }}" {{ request('case_id') == $case->id ? 'selected' : '' }}>
                            {{ $case->case_number }} - {{ Str::limit($case->case_title, 25) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                @if(request()->anyFilled(['search', 'category', 'case_id', 'client_id']))
                    <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Documents Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Document</th>
                        <th>Category</th>
                        <th>Associated Case / Client</th>
                        <th>Size</th>
                        <th>Uploaded By</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $doc)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="bi {{ $doc->icon }} fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $doc->title }}</div>
                                        <div class="text-muted small">{{ $doc->file_name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst(str_replace('_', ' ', $doc->category)) }}</span>
                                @if($doc->is_confidential)
                                    <span class="badge bg-danger-subtle text-danger" title="Confidential Document">Confidential</span>
                                @endif
                            </td>
                            <td>
                                @if($doc->legalCase)
                                    <a href="{{ route('cases.show', $doc->legalCase->id) }}" class="text-primary text-decoration-none fw-medium">
                                        {{ $doc->legalCase->case_number }}
                                    </a>
                                    <div class="text-muted small text-truncate" style="max-width: 180px;">{{ $doc->legalCase->case_title }}</div>
                                @elseif($doc->client)
                                    <a href="{{ route('clients.show', $doc->client->id) }}" class="text-dark text-decoration-none">
                                        {{ $doc->client->name }}
                                    </a>
                                @else
                                    <span class="text-muted">General Document</span>
                                @endif
                            </td>
                            <td>{{ $doc->formatted_size }}</td>
                            <td>{{ $doc->uploader->name ?? 'Staff' }}</td>
                            <td>{{ $doc->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('documents.preview', $doc->id) }}" target="_blank" class="btn btn-outline-secondary py-1 px-2" title="Preview In-Browser">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('documents.download', $doc->id) }}" class="btn btn-outline-secondary py-1 px-2" title="Download Original">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete file {{ $doc->title }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger py-1 px-2" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No documents uploaded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($documents->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $documents->links() }}
        </div>
    @endif
</div>
@endsection
