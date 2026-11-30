<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomerRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_number',
        'customer_id',
        'subject',
        'service_type',
        'request_date',
        'target_date',
        'status',
        'priority',
        'contact_person',
        'contact_phone',
        'contact_email',
        'location',
        'equipment_details',
        'scope_of_work',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'date',
            'target_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function latestQuotation(): HasOne
    {
        return $this->hasOne(Quotation::class)->latestOfMany();
    }

    public function inspectionTasks(): HasMany
    {
        return $this->hasMany(InspectionTask::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public static function generateNextNumber(): string
    {
        $year = date('Y');
        $prefix = "REQ-{$year}-";
        $latest = static::where('request_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('request_number');

        if ($latest && preg_match('/REQ-\d{4}-(\d+)/', $latest, $m)) {
            $seq = intval($m[1]) + 1;
        } else {
            $seq = 1;
        }

        return sprintf('%s%04d', $prefix, $seq);
    }
}
