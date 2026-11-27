@extends('layouts.app')

@section('title', $precedent->case_title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="{{ route('precedents.index') }}" class="text-secondary small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Back to Case Precedents
        </a>
        <h1 class="page-title mt-1">{{ $precedent->case_title }}</h1>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('precedents.bookmark', $precedent->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-sm {{ $precedent->is_bookmarked ? 'btn-warning text-dark' : 'btn-outline-secondary' }}">
                <i class="bi {{ $precedent->is_bookmarked ? 'bi-bookmark-fill' : 'bi-bookmark' }} me-1"></i>
                {{ $precedent->is_bookmarked ? 'Bookmarked' : 'Bookmark Precedent' }}
            </button>
        </form>
        <a href="{{ route('precedents.pdf', $precedent->id) }}" target="_blank" class="btn btn-sm btn-danger">
            <i class="bi bi-box-arrow-up-right me-1"></i> Open Full PDF
        </a>
    </div>
</div>

<div class="row g-3">
    <!-- Left Column: Metadata & Legal Summary -->
    <div class="col-12 col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-info-circle text-primary me-2"></i>Judgment Particulars</div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size: 12.5px;">
                    <dt class="col-4 text-muted">Court:</dt>
                    <dd class="col-8 fw-semibold">{{ $precedent->court_name }}</dd>

                    <dt class="col-4 text-muted">Citation:</dt>
                    <dd class="col-8 fw-semibold text-primary">{{ $precedent->citation ?: '—' }}</dd>

                    <dt class="col-4 text-muted">Case Number:</dt>
                    <dd class="col-8">{{ $precedent->case_number ?: '—' }}</dd>

                    <dt class="col-4 text-muted">CNR Number:</dt>
                    <dd class="col-8 fw-mono">{{ $precedent->cnr_number ?: '—' }}</dd>

                    <dt class="col-4 text-muted">Decision Date:</dt>
                    <dd class="col-8">{{ $precedent->decision_date ? $precedent->decision_date->format('d M Y') : '—' }}</dd>

                    <dt class="col-4 text-muted">Outcome:</dt>
                    <dd class="col-8">
                        <span class="badge {{ str_contains(strtolower($precedent->disposal_nature ?? ''), 'allow') ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                            {{ $precedent->disposal_nature ?: 'Disposed' }}
                        </span>
                    </dd>

                    <dt class="col-4 text-muted">Bench:</dt>
                    <dd class="col-8">{{ $precedent->bench_strength ?: '—' }}</dd>

                    <dt class="col-4 text-muted">Coram (Judges):</dt>
                    <dd class="col-8">{{ $precedent->judges ?: '—' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-lightbulb text-warning me-2"></i>Issue for Consideration & Headnotes</div>
            <div class="card-body" style="line-height: 1.6;">
                @if($precedent->issue_summary)
                    {{ $precedent->issue_summary }}
                @else
                    <span class="text-muted">No summary headnote was provided in metadata. Please read the full judgment PDF on the right.</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Embedded PDF Reader -->
    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Official Judgment Document</span>
                <a href="{{ route('precedents.pdf', $precedent->id) }}" target="_blank" class="small text-decoration-none">Download / Pop-out &rarr;</a>
            </div>
            <div class="card-body p-0">
                <iframe src="{{ route('precedents.pdf', $precedent->id) }}" style="width: 100%; height: 680px; border: none;" title="Judgment PDF"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
