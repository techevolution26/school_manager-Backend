<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'isbn',
        'title',
        'author',
        'copies_total',
        'copies_available',
    ];

    protected static function booted()
    {
        // Automatically scope queries to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑set tenant_id when creating
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }
}
