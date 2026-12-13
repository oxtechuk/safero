<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IsoCalibrationAsset extends Model
{
    protected $fillable = [
        'asset_code',
        'name',
        'serial_number',
        'manufacturer',
        'calibration_lab',
        'certificate_number',
        'last_calibration_date',
        'next_calibration_date',
        'status',
        'assigned_to',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'last_calibration_date' => 'date',
            'next_calibration_date' => 'date',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
