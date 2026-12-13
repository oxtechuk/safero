<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IsoAudit extends Model
{
    protected $fillable = [
        'audit_number',
        'title',
        'standard_code',
        'audit_type',
        'audit_date',
        'lead_auditor_id',
        'customer_id',
        'status',
        'findings_summary',
        'score',
    ];

    protected function casts(): array
    {
        return [
            'audit_date' => 'date',
            'score' => 'integer',
        ];
    }

    public function leadAuditor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lead_auditor_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function capas(): HasMany
    {
        return $this->hasMany(IsoCapa::class, 'audit_id');
    }
}
