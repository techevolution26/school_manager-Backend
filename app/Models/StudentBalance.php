<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class StudentBalance extends Model {
    protected $table = 'student_balances';

    protected $fillable = [
        'student_id',
        'total_invoiced',
        'total_paid',
        'balance',
    ];

    protected $casts = [
        'total_invoiced' => 'decimal:2',
        'total_paid'     => 'decimal:2',
        'balance'        => 'decimal:2',
    ];

    protected static function booted() {
        // Scope all queries to current tenant
        static::addGlobalScope( new TenantScope );
    }

    /**
    * The student this balance belongs to.
    */

    public function student() {
        return $this->belongsTo( User::class, 'student_id' );
    }
}
