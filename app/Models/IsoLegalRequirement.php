<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsoLegalRequirement extends Model
{
    protected $fillable = [
        'code',
        'title',
        'authority',
        'standard_code',
        'issue_date',
        'expiry_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'expiry_date' => 'date',
        ];
    }
}
