@extends('layouts.app')

@section('title', 'Case Precedents & Win Strategy')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h1 class="page-title"><i class="bi bi-journal-bookmark text-primary me-2"></i>Case Precedents & Win Strategy</h1>
        <div class="text-muted small">
            Check previous Supreme Court judgments, analyze legal issues & outcomes, and strengthen your arguments to increase your chances of winning.
        </div>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#syncAwsModal">
            <i class="bi bi-cloud-download me-1"></i> Sync from AWS Open Data
        </button>
    </div>
</div>

<!-- Stats Banner -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-4">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-bank2"></i></div>
            <div>
                <div class="stat-label">Indexed Judgments</div>
                <div class="stat-value">{{ number_format($totalCount) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-bookmark-star"></i></div>
            <div>
                <div class="stat-label">Bookmarked Precedents</div>
                <div class="stat-value">{{ number_format($bookmarkedCount) }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card stat-card mb-0">
            <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-unlock"></i></div>
            <div>
                <div class="stat-label">Access Mode</div>
                <div class="stat-value fs-6 fw-bold text-success">Free Public Archive (CC-BY-4.0)</div>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('precedents.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by topic, section (e.g. s.219, bail, appeal), party, judge, citation..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-4 col-md-2">
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Years</option>
                    @foreach($years as $yr)
                        <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-2">
                <select name="disposal" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Outcomes</option>
                    <option value="allowed" {{ request('disposal') == 'allowed' ? 'selected' : '' }}>Allowed / Won</option>
                    <option value="disposed" {{ request('disposal') == 'disposed' ? 'selected' : '' }}>Disposed Off</option>
                    <option value="dismissed" {{ request('disposal') == 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                </select>
            </div>
            <div class="col-4 col-md-1">
                <div class="form-check form-switch pt-1" title="Bookmarked Only">
                    <input class="form-check-input" type="checkbox" name="bookmarked" value="1" id="bookmarkedFilter" {{ request('bookmarked') ? 'checked' : '' }} onchange="this.form.submit()">
                    <label class="form-check-label small" for="bookmarkedFilter"><i class="bi bi-bookmark-fill text-warning"></i></label>
                </div>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Search</button>
                @if(request()->anyFilled(['search', 'year', 'disposal', 'bookmarked']))
                    <a href="{{ route('precedents.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Judgments List -->
@forelse($precedents as $p)
    <div class="card mb-2">
        <div class="card-body py-3 px-3">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <a href="{{ route('precedents.show', $p->id) }}" class="fw-bold text-primary text-decoration-none" style="font-size: 14px;">
                            {{ $p->case_title }}
                        </a>
                        @if($p->disposal_nature)
                            <span class="badge {{ str_contains(strtolower($p->disposal_nature), 'allow') ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $p->disposal_nature }}
                            </span>
                        @endif
                    </div>

                    <div class="text-muted small mb-2">
                        @if($p->citation)
                            <span class="fw-semibold text-dark me-2">{{ $p->citation }}</span>
                        @endif
                        @if($p->case_number)
                            <span class="me-2">&bull; {{ $p->case_number }}</span>
                        @endif
                        @if($p->decision_date)
                            <span class="me-2">&bull; Decided: {{ $p->decision_date->format('d M Y') }}</span>
                        @endif
                        @if($p->bench_strength)
                            <span>&bull; {{ $p->bench_strength }}</span>
                        @endif
                    </div>

                    @if($p->judges)
                        <div class="small text-secondary mb-2">
                            <strong>Coram:</strong> {{ $p->judges }}
                        </div>
                    @endif

                    @if($p->issue_summary)
                        <div class="bg-light p-2 rounded border-start border-3 border-primary small text-dark" style="line-height: 1.45;">
                            <strong>Issue & Headnote:</strong> {{ Str::limit($p->issue_summary, 320) }}
                        </div>
                    @endif
                </div>

                <div class="d-flex flex-column gap-1 text-end" style="min-width: 135px;">
                    <a href="{{ route('precedents.show', $p->id) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-book-half me-1"></i> Read Case
                    </a>
                    <a href="{{ route('precedents.pdf', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Open PDF
                    </a>
                    <form action="{{ route('precedents.bookmark', $p->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $p->is_bookmarked ? 'btn-warning text-dark' : 'btn-outline-secondary' }} w-100">
                            <i class="bi {{ $p->is_bookmarked ? 'bi-bookmark-fill' : 'bi-bookmark' }} me-1"></i>
                            {{ $p->is_bookmarked ? 'Saved' : 'Save' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-journal-x fs-2 mb-2 d-block"></i>
            <p class="mb-2">No judgments matched your search criteria.</p>
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#syncAwsModal">
                <i class="bi bi-cloud-download me-1"></i> Sync Judgments from AWS Open Data
            </button>
        </div>
    </div>
@endforelse

@if($precedents->hasPages())
    <div class="mt-3">
        {{ $precedents->links() }}
    </div>
@endif

<div class="text-center text-muted small mt-3 mb-2">
    Public Judgment Archive powered by <strong>AWS Registry of Open Data</strong> (Indian Supreme Court Judgments by eCourts / Dattam Labs &bull; License: CC-BY-4.0). No AWS account required.
</div>

<!-- Sync AWS Open Data Modal -->
<div class="modal fade" id="syncAwsModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form action="{{ route('precedents.sync') }}" method="POST">
                @csrf
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold">Sync Judgments (AWS S3)</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Judgment Year</label>
                        <select name="year" class="form-select">
                            @for($y = 2025; $y >= 2015; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Records to Fetch</label>
                        <select name="limit" class="form-select">
                            <option value="15">15 Judgments</option>
                            <option value="25" selected>25 Judgments</option>
                            <option value="50">50 Judgments</option>
                        </select>
                    </div>
                    <div class="text-muted small">
                        Fetches metadata anonymously from <code>s3://indian-supreme-court-judgments</code>.
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">Start Sync</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
