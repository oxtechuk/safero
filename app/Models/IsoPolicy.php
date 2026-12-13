<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsoPolicy extends Model
{
    protected $fillable = [
        'code',
        'title',
        'standards',
        'owner',
        'effective_date',
        'summary',
        'commitments',
    ];

    protected function casts(): array
    {
        return [
            'standards' => 'array',
            'commitments' => 'array',
            'effective_date' => 'date',
        ];
    }
}
