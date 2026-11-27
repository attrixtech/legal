<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hearing extends Model
{
    protected $fillable = [
        'case_id',
        'hearing_date',
        'hearing_time',
        'court_room',
        'judge_name',
        'purpose',
        'summary_of_proceedings',
        'order_details',
        'next_hearing_date',
        'next_hearing_purpose',
        'attended_by',
        'status',
    ];

    protected $casts = [
        'hearing_date' => 'date',
        'next_hearing_date' => 'date',
    ];

    protected static function booted()
    {
        static::saved(function ($hearing) {
            $case = $hearing->legalCase;
            if ($case) {
                // If this hearing has next_hearing_date, update case next_hearing_date
                if ($hearing->next_hearing_date) {
                    $case->update(['next_hearing_date' => $hearing->next_hearing_date]);
                } else {
                    // Update to the earliest upcoming scheduled hearing
                    $upcoming = Hearing::where('case_id', $case->id)
                        ->where('hearing_date', '>=', now()->toDateString())
                        ->where('status', 'scheduled')
                        ->orderBy('hearing_date', 'asc')
                        ->first();
                    $case->update(['next_hearing_date' => $upcoming ? $upcoming->hearing_date : null]);
                }
            }
        });
    }

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }
}
