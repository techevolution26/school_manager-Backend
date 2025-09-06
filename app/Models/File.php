<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    protected $table = 'files';

    protected $fillable = [
        'disk',
        'path',
        'mime_type',
        'size',
    ];

    protected static function booted()
    {
        // Scope to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑set tenant_id on create
        static::creating(fn($model) => $model->tenant_id = app('currentTenant')->id);
    }

    /**
     * Return a URL for downloading/viewing the file.
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /**
     * Delete the underlying file from storage when the record is deleted.
     */
    protected static function bootedCleanup()
    {
        static::deleting(function ($model) {
            Storage::disk($model->disk)->delete($model->path);
        });
    }
}
