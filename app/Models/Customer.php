<?php

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'tax_id',
        'address',
        'notes',
    ];

    /**
     * @return HasMany<Certificate, $this>
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * @return HasMany<Inspection, $this>
     */
    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    /**
     * @return HasMany<Invoice, $this>
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * @return HasOne<User, $this>
     */
    public function portalUser(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function customerRequests(): HasMany
    {
        return $this->hasMany(CustomerRequest::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(InspectionTask::class);
    }

    public function isoSubmissions(): HasMany
    {
        return $this->hasMany(IsoFormSubmission::class);
    }

    public function isoCapas(): HasMany
    {
        return $this->hasMany(IsoCapa::class);
    }

    public function isoAudits(): HasMany
    {
        return $this->hasMany(IsoAudit::class);
    }
}
