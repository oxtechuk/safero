<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsoJobDescription extends Model
{
    protected $fillable = [
        'code',
        'title',
        'department',
        'reports_to',
        'education',
        'experience',
        'responsibilities',
        'competencies',
        'linked_procedures',
    ];

    protected function casts(): array
    {
        return [
            'responsibilities' => 'array',
            'competencies' => 'array',
            'linked_procedures' => 'array',
        ];
    }
}
