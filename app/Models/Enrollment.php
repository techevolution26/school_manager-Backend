<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Enrollment extends Model
{
    protected $table = 'enrollments';

    protected $fillable = [
        'student_id',
        'class_id',
    ];

    /**
     * Apply the tenant scope and auto‑set tenant_id on create.
     */
    protected static function booted()
    {
        // Automatically scope all queries to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑fill tenant_id when creating a new enrollment
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * Relation: the enrolled student (a User with student role).
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Relation: the class into which the student is enrolled.
     */
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
}
