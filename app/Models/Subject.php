<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Subject extends Model
{
    protected $table = 'subjects';

    protected $fillable = [
        'code',
        'name',
    ];

    /**
     * Apply the tenant scope and auto‑set tenant_id on create.
     */
    protected static function booted()
    {
        // Scope all queries to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑fill tenant_id on new records
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * Many‑to‑many: which classes offer this subject.
     */
    public function classes()
    {
        return $this->belongsToMany(
            Classes::class,
            'class_subject',
            'subject_id',
            'class_id'
        );
    }
}
