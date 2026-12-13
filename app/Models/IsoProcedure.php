<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IsoProcedure extends Model
{
    protected $fillable = [
        'code',
        'title',
        'package_type',
        'category',
        'standards',
        'clauses',
        'version',
        'issue_date',
        'review_date',
        'owner_role',
        'owner_user_id',
        'status',
        'purpose',
        'scope',
        'steps',
        'controls',
        'linked_forms',
        'kpis',
    ];

    protected function casts(): array
    {
        return [
            'standards' => 'array',
            'clauses' => 'array',
            'steps' => 'array',
            'controls' => 'array',
            'linked_forms' => 'array',
            'kpis' => 'array',
            'issue_date' => 'date',
            'review_date' => 'date',
        ];
    }

    public function ownerUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }
}
