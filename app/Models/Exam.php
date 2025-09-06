<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Exam extends Model
{
    protected $table = 'exams';

    protected $fillable = [
        'class_id',
        'subject_id',
        'title',
        'starts_at',
        'duration_minutes',
        'is_online',
    ];

    protected $casts = [
        'starts_at'        => 'datetime',
        'is_online'        => 'boolean',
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
     * The class this exam belongs to
     */
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    /**
     * The subject this exam covers
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    /**
     * The questions assigned to this exam
     */
    public function questions()
    {
        return $this->belongsToMany(
            Question::class,
            'exam_question',
            'exam_id',
            'question_id'
        )->withPivot('order');
    }

    /**
     * Students’ results for this exam
     */
    public function results()
    {
        return $this->hasMany(ExamResult::class, 'exam_id');
    }
}
