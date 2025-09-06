<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Invoice extends Model
{
    protected $table = 'invoices';

    protected $fillable = [
        'student_id',
        'invoice_number',
        'issued_at',
        'due_at',
        'total_amount',
        'status',
        'line_items',
    ];

    protected $casts = [
        'issued_at'   => 'date',
        'due_at'      => 'date',
        'total_amount'=> 'decimal:2',
        'line_items'  => 'array',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
            // Auto-generate invoice number if not provided
            $model->invoice_number ??= 'INV-' . now()->format('YmdHis') . '-' . rand(100,999);
        });
    }

    /**
     * The billed student (a User).
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Payments applied to this invoice.
     */
    public function payments()
    {
        return $this->belongsToMany(
            Payment::class,
            'invoice_payment',
            'invoice_id',
            'payment_id'
        )->withPivot('applied_amount');
    }
}
