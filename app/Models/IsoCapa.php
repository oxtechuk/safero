<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IsoCapa extends Model
{
    protected $fillable = [
        'capa_number',
        'title',
        'source',
        'severity',
        'standard_code',
        'clause',
        'audit_id',
        'customer_id',
        'certificate_id',
        'inspection_task_id',
        'assigned_to',
        'due_date',
        'closed_at',
        'status',
        'root_cause',
        'corrective_action',
        'preventive_action',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'closed_at' => 'datetime',
        ];
    }

    public function audit(): BelongsTo
    {
        return $this->belongsTo(IsoAudit::class, 'audit_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    public function inspectionTask(): BelongsTo
    {
        return $this->belongsTo(InspectionTask::class, 'inspection_task_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
