<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;
use Illuminate\Support\Facades\DB;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'student_id',
        'reference',
        'paid_at',
        'amount',
        'method',
        'details',
    ];

    protected $casts = [
        'paid_at'  => 'date',
        'amount'   => 'decimal:2',
        'details'  => 'array',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });

        // After creating a payment, update balances
        static::created(function (Payment $payment) {
            // Update student_balances
            DB::table('student_balances')
                ->updateOrInsert(
                    ['tenant_id' => $payment->tenant_id, 'student_id' => $payment->student_id],
                    [
                        'total_paid'   => DB::raw("COALESCE(total_paid,0) + {$payment->amount}"),
                        'balance'      => DB::raw("COALESCE(total_invoiced,0) - (COALESCE(total_paid,0) + {$payment->amount})"),
                        'updated_at'   => now(),
                    ]
                );
        });
    }

    /**
     * The student who made the payment.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Invoices this payment has been applied to.
     */
    public function invoices()
    {
        return $this->belongsToMany(
            Invoice::class,
            'invoice_payment',
            'payment_id',
            'invoice_id'
        )->withPivot('applied_amount');
    }
}
