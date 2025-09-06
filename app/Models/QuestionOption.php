<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class QuestionOption extends Model {
    protected $table = 'question_options';

    protected $fillable = [
        'question_id',
        'text',
        'is_correct',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    protected static function booted() {
        static::addGlobalScope( new TenantScope );
    }

    public function question() {
        return $this->belongsTo( Question::class );
    }
}
