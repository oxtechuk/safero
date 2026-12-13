<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IsoFormSubmission extends Model
{
    protected $fillable = [
        'submission_number',
        'template_id',
        'customer_id',
        'inspection_task_id',
        'certificate_id',
        'submitted_by',
        'submission_date',
        'status',
        'data',
        'signature_data',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'submission_date' => 'date',
            'data' => 'array',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(IsoFormTemplate::class, 'template_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function inspectionTask(): BelongsTo
    {
        return $this->belongsTo(InspectionTask::class, 'inspection_task_id');
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
