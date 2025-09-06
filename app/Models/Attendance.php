<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Attendance extends Model
{
    protected $table = 'attendance';

    protected $fillable = [
        'class_id',
        'student_id',
        'date',
        'status',
    ];

    protected $casts = [
        'date'   => 'date',
    ];

    protected static function booted()
    {
        // Automatically scope all queries to the current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑fill tenant_id on create
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * The student this attendance record belongs to.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * The class this attendance record belongs to.
     */
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
}
