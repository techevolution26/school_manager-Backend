<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class AttendanceSummary extends Model
{
    protected $table = 'attendance_summaries';

    protected $fillable = [
        'class_id',
        'date',
        'present_count',
        'absent_count',
        'late_count',
    ];

    protected $casts = [
        'date'          => 'date',
        'present_count' => 'integer',
        'absent_count'  => 'integer',
        'late_count'    => 'integer',
    ];

    protected static function booted()
    {
        // Apply tenant filter
        static::addGlobalScope(new TenantScope);
    }

    /**
     * The class this summary belongs to.
     */
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
}
