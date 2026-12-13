<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsoAlertRule extends Model
{
    protected $fillable = [
        'rule_code',
        'title',
        'module',
        'frequency_label',
        'lead_days',
        'enabled',
        'severity',
        'procedure_ref',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'lead_days' => 'integer',
        ];
    }
}
