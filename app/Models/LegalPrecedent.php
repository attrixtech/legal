<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalPrecedent extends Model
{
    protected $fillable = [
        'source',
        'court_name',
        'case_title',
        'citation',
        'case_number',
        'cnr_number',
        'decision_date',
        'year',
        'judges',
        'disposal_nature',
        'bench_strength',
        'issue_summary',
        's3_path',
        'pdf_url',
        'is_bookmarked',
    ];

    protected $casts = [
        'decision_date' => 'date',
        'is_bookmarked' => 'boolean',
    ];
}
