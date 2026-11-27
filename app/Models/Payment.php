<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'payment_number',
        'invoice_id',
        'client_id',
        'case_id',
        'amount',
        'payment_date',
        'payment_method',
        'transaction_reference',
        'cheque_number',
        'cheque_date',
        'bank_name',
        'status',
        'idempotency_key',
        'notes',
        'received_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'cheque_date' => 'date',
    ];

    public static function generateReceiptNumber(): string
    {
        $year = date('Y');
        $last = self::where('payment_number', 'LIKE', "REC-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        $number = 1;
        if ($last && preg_match("/REC-{$year}-(\d+)/", $last->payment_number, $matches)) {
            $number = intval($matches[1]) + 1;
        }

        return sprintf("REC-%s-%04d", $year, $number);
    }

    protected static function booted()
    {
        static::saved(function ($payment) {
            if ($payment->invoice_id && $payment->invoice) {
                $payment->invoice->recalculateBalances();
            }
        });

        static::deleted(function ($payment) {
            if ($payment->invoice_id && $payment->invoice) {
                $payment->invoice->recalculateBalances();
            }
        });
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id')->withTrashed();
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id')->withTrashed();
    }

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id')->withTrashed();
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
