<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class ExamResult extends Model
{
    protected $table = 'exam_results';

    protected $fillable = [
        'exam_id',
        'student_id',
        'score',
        'answers',
    ];

    protected $casts = [
        'score'   => 'decimal:2',
        'answers' => 'array',
    ];

    protected static function booted()
    {
        // Scope queries to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑set tenant_id on create
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * The exam for this result.
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * The student who took the exam.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
