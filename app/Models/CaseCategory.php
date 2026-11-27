<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseCategory extends Model
{
    protected $fillable = [
        'name',
        'code',
        'color',
        'description',
    ];

    public function cases()
    {
        return $this->hasMany(LegalCase::class, 'case_category_id');
    }
}
