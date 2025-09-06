<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class SchoolClass extends Model
{
    // If you prefer, you can rename this model (e.g. SchoolClass),
    // but here we match the table name 'classes'.
    protected $table = 'classes';

    protected $fillable = [
        'grade_level_id',
        'name',
    ];

    /**
     * Apply the tenant scope and auto-fill tenant_id on create.
     */
    protected static function booted()
    {
        // Automatically scope all queries to the current tenant
        static::addGlobalScope(new TenantScope);

        // Whenever we create a new class, set tenant_id
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * Relation: a class belongs to a grade level.
     */
    public function gradeLevel()
    {
        return $this->belongsTo(GradeLevel::class);
    }

    /**
     * Relation: a class has many enrollments, students, etc.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
