<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsoWorkInstruction extends Model
{
    protected $fillable = [
        'code',
        'title',
        'linked_procedure',
        'department',
        'standards',
        'safety_notes',
        'steps',
    ];

    protected function casts(): array
    {
        return [
            'standards' => 'array',
            'steps' => 'array',
        ];
    }
}
