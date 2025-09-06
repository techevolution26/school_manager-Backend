<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class ExamPerformanceSummary extends Model {
    protected $table = 'exam_performance_summaries';

    protected $fillable = [
        'exam_id',
        'average_score',
        'highest_score',
        'lowest_score',
    ];

    protected $casts = [
        'average_score' => 'decimal:2',
        'highest_score' => 'decimal:2',
        'lowest_score'  => 'decimal:2',
    ];

    protected static function booted() {
        // Apply tenant filter
        static::addGlobalScope( new TenantScope );
    }

    /**
    * The exam this summary belongs to.
    */

    public function exam() {
        return $this->belongsTo( Exam::class );
    }
}
