@extends('layouts.app')

@section('title', 'Case Precedents & Win Strategy')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h1 class="page-title"><i class="bi bi-journal-bookmark text-primary me-2"></i>Case Precedents & Win Strategy</h1>
        <div class="text-muted small">
            Check previous Supreme Court & State High Court judgments, analyze legal issues & outcomes, and strengthen your arguments to increase your chances of winning.
        </div>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#syncAwsModal">
            <i class="bi bi-cloud-download me-1"></i> Download by State / Type / Keyword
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
                <div class="stat-label">Public Open Data Source</div>
                <div class="stat-value fs-6 fw-bold text-success">SC & 25 High Courts (Free)</div>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Search & Filter Bar -->
<div class="card mb-3">
    <div class="card-body p-2">
        <form method="GET" action="{{ route('precedents.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Keyword, section (e.g. s.219, bail, 138), party, citation..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <select name="state" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All States / Courts</option>
                    @foreach($states as $st)
                        <option value="{{ $st }}" {{ request('state') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="case_type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Case Types</option>
                    @foreach($caseTypes as $ct)
                        <option value="{{ $ct }}" {{ request('case_type') == $ct ? 'selected' : '' }}>{{ $ct }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-1">
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Year</option>
                    @foreach($years as $yr)
                        <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-8 col-md-3">
                <div class="input-group input-group-sm">
                    <select name="disposal" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Outcomes</option>
                        <option value="allow" {{ request('disposal') == 'allow' ? 'selected' : '' }}>Allowed / Won</option>
                        <option value="dispos" {{ request('disposal') == 'dispos' ? 'selected' : '' }}>Disposed</option>
                        <option value="dismiss" {{ request('disposal') == 'dismiss' ? 'selected' : '' }}>Dismissed</option>
                    </select>
                    <div class="input-group-text bg-white" title="Bookmarked Only">
                        <input class="form-check-input mt-0" type="checkbox" name="bookmarked" value="1" {{ request('bookmarked') ? 'checked' : '' }} onchange="this.form.submit()">
                        <i class="bi bi-bookmark-fill text-warning ms-1"></i>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                    @if(request()->anyFilled(['search', 'state', 'case_type', 'year', 'disposal', 'judge', 'bookmarked']))
                        <a href="{{ route('precedents.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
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
                        <span class="badge {{ $p->source === 'supreme_court' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info' }}">
                            {{ $p->state ?: $p->court_name }}
                        </span>
                        @if($p->case_type)
                            <span class="badge bg-light text-dark border">{{ $p->case_type }}</span>
                        @endif
                        @if($p->disposal_nature)
                            <span class="badge {{ str_contains(strtolower($p->disposal_nature), 'allow') ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $p->disposal_nature }}
                            </span>
                        @endif
                    </div>

                    <div class="mb-1">
                        <a href="{{ route('precedents.show', $p->id) }}" class="fw-bold text-dark text-decoration-none" style="font-size: 14px;">
                            {{ $p->case_title }}
                        </a>
                    </div>

                    <div class="text-muted small mb-2">
                        @if($p->citation)
                            <span class="fw-semibold text-primary me-2">{{ $p->citation }}</span>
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
                            <strong>Coram / Judge:</strong> {{ $p->judges }}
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
            <p class="mb-2">No judgments found locally for this filter.</p>
            @php
                $matchedCode = null;
                if (request('state')) {
                    foreach ($courtDirectory as $code => $info) {
                        if ($info['state'] === request('state')) {
                            $matchedCode = $code;
                            break;
                        }
                    }
                }
            @endphp
            @if($matchedCode)
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                    <form action="{{ route('precedents.sync') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="court_code" value="{{ $matchedCode }}">
                        <input type="hidden" name="year" value="{{ request('year', 2025) }}">
                        <input type="hidden" name="limit" value="20">
                        <input type="hidden" name="case_type" value="{{ request('case_type') }}">
                        <input type="hidden" name="keyword" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-cloud-download me-1"></i> Download {{ request('state') }} Judgments Now (Free)
                        </button>
                    </form>
                    @if(request('search') || request('case_type'))
                        <form action="{{ route('precedents.sync') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="court_code" value="{{ $matchedCode }}">
                            <input type="hidden" name="year" value="{{ request('year', 2025) }}">
                            <input type="hidden" name="limit" value="20">
                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-cloud-arrow-down me-1"></i> Download All {{ request('state') }} (No Filters)
                            </button>
                        </form>
                    @endif
                </div>
            @else
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#syncAwsModal">
                    <i class="bi bi-cloud-download me-1"></i> Download Judgments by State / Type / Keyword
                </button>
            @endif
        </div>
    </div>
@endforelse

@if($precedents->hasPages())
    <div class="mt-3">
        {{ $precedents->links() }}
    </div>
@endif

<div class="text-center text-muted small mt-3 mb-2">
    Public Judgment Archive powered by <strong>AWS Registry of Open Data</strong> (Indian Supreme Court & High Court Judgments by eCourts / Dattam Labs &bull; License: CC-BY-4.0). No AWS account required.
</div>

<!-- Sync AWS Open Data Modal (State / Type / Keyword) -->
<div class="modal fade" id="syncAwsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('precedents.sync') }}" method="POST">
                @csrf
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold"><i class="bi bi-cloud-download text-primary me-2"></i>Download Judgments from AWS Open Data</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Court / State <span class="text-danger">*</span></label>
                        @php
                            $selectedCourtCode = 'supreme_court';
                            if (request('state')) {
                                foreach ($courtDirectory as $code => $info) {
                                    if ($info['state'] === request('state')) {
                                        $selectedCourtCode = $code;
                                        break;
                                    }
                                }
                            }
                        @endphp
                        <select name="court_code" class="form-select" required>
                            @foreach($courtDirectory as $code => $info)
                                <option value="{{ $code }}" {{ $selectedCourtCode === $code ? 'selected' : '' }}>{{ $info['state'] }} &mdash; {{ $info['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Decision Year <span class="text-danger">*</span></label>
                            <select name="year" class="form-select" required>
                                @for($y = 2025; $y >= 2015; $y--)
                                    <option value="{{ $y }}" {{ (int)request('year', 2025) === $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Max Cases to Download</label>
                            <select name="limit" class="form-select" required>
                                <option value="10">10 Judgments</option>
                                <option value="20" selected>20 Judgments</option>
                                <option value="30">30 Judgments</option>
                                <option value="50">50 Judgments</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Case Type Filter (Optional)</label>
                            <select name="case_type" class="form-select">
                                <option value="">Any Case Type</option>
                                <option value="Criminal" {{ request('case_type') === 'Criminal' ? 'selected' : '' }}>Criminal Appeal / Revision</option>
                                <option value="Civil" {{ request('case_type') === 'Civil' ? 'selected' : '' }}>Civil Appeal / Suit</option>
                                <option value="Writ" {{ request('case_type') === 'Writ' ? 'selected' : '' }}>Writ Petition</option>
                                <option value="Bail" {{ request('case_type') === 'Bail' ? 'selected' : '' }}>Bail Application</option>
                                <option value="Arbitration" {{ request('case_type') === 'Arbitration' ? 'selected' : '' }}>Arbitration</option>
                                <option value="Matrimonial" {{ request('case_type') === 'Matrimonial' ? 'selected' : '' }}>Matrimonial / Family</option>
                                <option value="SLP" {{ request('case_type') === 'SLP' ? 'selected' : '' }}>Special Leave Petition</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Keyword / Section (Optional)</label>
                            <input type="text" name="keyword" class="form-control" placeholder="e.g. bail, 138, 420, property" value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="alert alert-light border small text-muted mb-0 py-2">
                        <i class="bi bi-info-circle me-1"></i>
                        Downloads metadata directly from public AWS S3 buckets (no AWS account required).
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-download me-1"></i> Download & Index Cases
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
