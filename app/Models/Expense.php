<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'expense_number',
        'case_id',
        'category',
        'amount',
        'expense_date',
        'payment_method',
        'vendor_or_payee',
        'receipt_file',
        'is_billable',
        'invoice_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
        'is_billable' => 'boolean',
    ];

    public static function generateExpenseNumber(): string
    {
        $year = date('Y');
        $last = self::where('expense_number', 'LIKE', "EXP-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        $number = 1;
        if ($last && preg_match("/EXP-{$year}-(\d+)/", $last->expense_number, $matches)) {
            $number = intval($matches[1]) + 1;
        }

        return sprintf("EXP-%s-%04d", $year, $number);
    }

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
