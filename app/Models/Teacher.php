<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Teacher extends Model
{
    protected $table = 'teachers';

    protected $fillable = [
        'user_id',
        'profile',
    ];

    protected $casts = [
        'profile' => 'array',
    ];

    /**
     * Apply the tenant scope and auto‑set tenant_id on create.
     */
    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * The user account for this teacher.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
