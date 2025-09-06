<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class BookLoan extends Model
{
    protected $table = 'book_loans';

    protected $fillable = [
        'book_id',
        'student_id',
        'issued_at',
        'due_at',
        'returned_at',
    ];

    protected $casts = [
        'issued_at'   => 'date',
        'due_at'      => 'date',
        'returned_at' => 'date',
    ];

    protected static function booted()
    {
        // Apply tenant scope
        static::addGlobalScope(new TenantScope);

        // Auto‑set tenant_id and issued_at on create
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
            $model->issued_at = $model->issued_at ?? now();
        });

        // After creating, decrement book availability
        static::created(function (BookLoan $loan) {
            $loan->book()->decrement('copies_available');
        });

        // After updating returned_at, increment availability
        static::updated(function (BookLoan $loan) {
            if ($loan->wasChanged('returned_at') && $loan->returned_at) {
                $loan->book()->increment('copies_available');
            }
        });
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
