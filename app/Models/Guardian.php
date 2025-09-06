<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guardian extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];

    /**
     * Many-to-Many: Guardian has many students.
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'guardian_student', 'guardian_id', 'student_id')
                    ->withTimestamps();
    }
}
