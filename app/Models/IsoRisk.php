<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IsoRisk extends Model
{
    protected $fillable = [
        'risk_code',
        'title',
        'category',
        'standard_code',
        'likelihood',
        'severity',
        'risk_score',
        'mitigation_plan',
        'owner_user_id',
        'status',
        'review_date',
    ];

    protected function casts(): array
    {
        return [
            'likelihood' => 'integer',
            'severity' => 'integer',
            'risk_score' => 'integer',
            'review_date' => 'date',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }
}
