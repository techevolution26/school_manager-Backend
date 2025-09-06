<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class TermDate extends Model
{
    protected $table = 'term_dates';

    protected $fillable = [
        'start_date',
        'end_date',
        'term_name',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    protected static function booted()
    {
        // Scope all queries to the current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑set tenant_id when creating
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }
}
