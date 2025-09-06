<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Announcement extends Model
{
    protected $table = 'announcements';

    protected $fillable = [
        'title',
        'content',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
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
