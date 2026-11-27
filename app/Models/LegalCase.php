<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LegalCase extends Model
{
    use SoftDeletes;

    protected $table = 'cases';

    protected $fillable = [
        'case_number',
        'case_title',
        'client_id',
        'case_category_id',
        'court_id',
        'court_name',
        'registration_number',
        'cnr_number',
        'plaintiff',
        'defendant',
        'opposite_party_advocate',
        'judge_name',
        'filing_date',
        'next_hearing_date',
        'status',
        'stage',
        'priority',
        'total_agreed_fee',
        'act_sections',
        'description',
        'relief_sought',
    ];

    protected $casts = [
        'filing_date' => 'date',
        'next_hearing_date' => 'date',
        'total_agreed_fee' => 'decimal:2',
    ];

    public static function generateCaseNumber(): string
    {
        $year = date('Y');
        $last = self::withTrashed()
            ->where('case_number', 'LIKE', "LD-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        $number = 1;
        if ($last && preg_match("/LD-{$year}-(\d+)/", $last->case_number, $matches)) {
            $number = intval($matches[1]) + 1;
        }

        return sprintf("LD-%s-%04d", $year, $number);
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id')->withTrashed();
    }

    public function category()
    {
        return $this->belongsTo(CaseCategory::class, 'case_category_id');
    }

    public function court()
    {
        return $this->belongsTo(Court::class, 'court_id');
    }

    public function hearings()
    {
        return $this->hasMany(Hearing::class, 'case_id')->orderBy('hearing_date', 'desc');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'case_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'case_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'case_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'case_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'case_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'case_id');
    }

    public function nextHearing()
    {
        return $this->hasOne(Hearing::class, 'case_id')
            ->where('hearing_date', '>=', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('hearing_date', 'asc');
    }

    public function getEffectiveCourtNameAttribute(): string
    {
        if ($this->court) {
            return $this->court->name . ($this->court->bench_or_room ? " ({$this->court->bench_or_room})" : '');
        }
        return $this->court_name ?: 'Court Not Specified';
    }

    public function getTotalBilledAttribute(): float
    {
        return (float) $this->invoices()->sum('total_amount');
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->where('status', 'completed')->sum('amount');
    }

    public function getTotalExpensesAttribute(): float
    {
        return (float) $this->expenses()->sum('amount');
    }

    public function getBalanceFeeAttribute(): float
    {
        $billed = $this->total_billed > 0 ? $this->total_billed : (float) $this->total_agreed_fee;
        return max(0, $billed - $this->total_paid);
    }
}
