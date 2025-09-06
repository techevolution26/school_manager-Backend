<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;

class Conversation extends Model
{
    protected $table = 'conversations';

    protected $fillable = [
        'subject',
    ];

    protected static function booted()
    {
        // Scope all queries to current tenant
        static::addGlobalScope(new TenantScope);

        // Auto-fill tenant_id when creating
        static::creating(function ($model) {
            $model->tenant_id = app('currentTenant')->id;
        });
    }

    /**
     * The messages in this conversation.
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'conversation_id');
    }
}
