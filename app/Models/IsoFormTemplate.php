<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IsoFormTemplate extends Model
{
    protected $fillable = [
        'code',
        'title',
        'department',
        'linked_procedure',
        'retention_period',
        'standards',
        'description',
        'fields',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'standards' => 'array',
            'fields' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(IsoFormSubmission::class, 'template_id');
    }
}
