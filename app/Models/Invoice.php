<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'client_id',
        'case_id',
        'title',
        'fee_type',
        'subtotal',
        'tax_percentage',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'balance_amount',
        'status',
        'invoice_date',
        'due_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_percentage' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'invoice_date' => 'date',
        'due_date' => 'date',
    ];

    public static function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $last = self::withTrashed()
            ->where('invoice_number', 'LIKE', "INV-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        $number = 1;
        if ($last && preg_match("/INV-{$year}-(\d+)/", $last->invoice_number, $matches)) {
            $number = intval($matches[1]) + 1;
        }

        return sprintf("INV-%s-%04d", $year, $number);
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id')->withTrashed();
    }

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id')->withTrashed();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recalculateBalances(): void
    {
        $paid = (float) $this->payments()->where('status', 'completed')->sum('amount');
        $balance = max(0, (float) $this->total_amount - $paid);

        $status = 'unpaid';
        if ($balance <= 0 && $this->total_amount > 0) {
            $status = 'paid';
        } elseif ($paid > 0) {
            $status = 'partially_paid';
        }

        $this->updateQuietly([
            'paid_amount' => $paid,
            'balance_amount' => $balance,
            'status' => $status,
        ]);
    }
}
