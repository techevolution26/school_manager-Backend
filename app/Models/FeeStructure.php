<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class FeeStructure extends Model
{
    protected $table = 'fee_structures';

    protected $fillable = [
        'code',
        'name',
        'amount',
        'frequency',
        'applicable_to',
    ];

    protected $casts = [
        'amount'        => 'decimal:2',
        'applicable_to' => 'array',
    ];

    protected static function booted()
    {
        // Scope to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑set tenant_id on create
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }
}
