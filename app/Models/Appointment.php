<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'client_id',
        'client_name',
        'case_id',
        'title',
        'appointment_date',
        'start_time',
        'end_time',
        'location',
        'type',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
