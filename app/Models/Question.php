<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Question extends Model
{
    protected $table = 'questions';

    protected $fillable = [
        'type',
        'prompt',
        'points',
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    protected static function booted()
    {
        // Scope all queries to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑fill tenant_id when creating new questions
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * The options for MCQs (empty for essay/true_false).
     */
    public function options()
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }

    /**
     * Exams this question appears in.
     */
    public function exams()
    {
        return $this->belongsToMany(
            Exam::class,
            'exam_question',
            'question_id',
            'exam_id'
        )->withPivot('order');
    }
}
