<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'type',
        'data',
        'read_at',
    ];

    protected $casts = [
        'data'    => 'array',
        'read_at' => 'datetime',
    ];

    protected static function booted()
    {
        // Automatically scope all queries to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑fill tenant_id on create
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * The user who receives the notification.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mark the notification as read.
     */
    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }

    /**
     * Check if it’s read.
     */
    public function getIsReadAttribute(): bool
    {
        return ! is_null($this->read_at);
    }
}
