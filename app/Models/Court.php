<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    protected $fillable = [
        'name',
        'court_type',
        'bench_or_room',
        'city',
        'state',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function cases()
    {
        return $this->hasMany(LegalCase::class, 'court_id');
    }
}
