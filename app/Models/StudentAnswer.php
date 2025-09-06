<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentAnswer extends Model {
    use HasFactory;

    protected $fillable = [
        'student_id',
        'exam_id',
        'question_id',
        'answer',
        'selected_option_id',
        'is_correct',
    ];

    /**
    * Relationships
    */

    // Student who answered

    public function student() {
        return $this->belongsTo( User::class, 'student_id' );
    }

    // Exam the question belongs to

    public function exam() {
        return $this->belongsTo( Exam::class );
    }

    // The question answered

    public function question() {
        return $this->belongsTo( Question::class );
    }

    // Option selected ( for multiple choice )

    public function selectedOption() {
        return $this->belongsTo( QuestionOption::class, 'selected_option_id' );
    }
}
