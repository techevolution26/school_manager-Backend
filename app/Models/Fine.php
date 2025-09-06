<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Fine extends Model
{
    protected $table = 'fines';

    protected $fillable = [
        'loan_id',
        'amount',
        'paid',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid'   => 'boolean',
    ];

    protected static function booted()
    {
        // Automatically scope queries to the current tenant
        static::addGlobalScope(new TenantScope);

        // Auto‑set tenant_id on create
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * The related book loan.
     */
    public function loan()
    {
        return $this->belongsTo(BookLoan::class, 'loan_id');
    }
}
