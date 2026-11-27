<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'client_code',
        'name',
        'client_type',
        'email',
        'phone',
        'alternate_phone',
        'address',
        'city',
        'state',
        'postal_code',
        'company_name',
        'tax_id',
        'emergency_contact',
        'notes',
        'status',
    ];

    public static function generateClientCode(): string
    {
        $year = date('Y');
        $lastClient = self::withTrashed()
            ->where('client_code', 'LIKE', "CLI-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        $number = 1;
        if ($lastClient && preg_match("/CLI-{$year}-(\d+)/", $lastClient->client_code, $matches)) {
            $number = intval($matches[1]) + 1;
        }

        return sprintf("CLI-%s-%04d", $year, $number);
    }

    public function cases()
    {
        return $this->hasMany(LegalCase::class, 'client_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'client_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'client_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'client_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'client_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'client_id');
    }

    public function getActiveCasesCountAttribute(): int
    {
        return $this->cases()->whereNotIn('status', ['disposed', 'closed'])->count();
    }

    public function getTotalBilledAttribute(): float
    {
        return (float) $this->invoices()->sum('total_amount');
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->where('status', 'completed')->sum('amount');
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return max(0, $this->total_billed - $this->total_paid);
    }
}
