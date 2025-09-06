<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Classroom extends Model
{
    protected $fillable = [
        'tenant_id',
        'grade_level_id',
        'name',
        'description',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    public function gradeLevel()
    {
        return $this->belongsTo(GradeLevel::class);
    }
}
