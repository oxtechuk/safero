<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsoStandard extends Model
{
    protected $fillable = [
        'code',
        'name_ar',
        'name_en',
        'version',
        'scope',
        'accent_hex',
        'is_core',
        'is_active',
        'clauses',
    ];

    protected function casts(): array
    {
        return [
            'is_core' => 'boolean',
            'is_active' => 'boolean',
            'clauses' => 'array',
        ];
    }
}
