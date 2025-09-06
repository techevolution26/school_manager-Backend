<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model {
    protected $fillable = [ 'name', 'guard_name', 'label' ];

    // users that have this role ( tenant-scoped via pivot )

    public function users() {
        return $this->belongsToMany( User::class, 'role_user' )
        ->withPivot( 'tenant_id' )
        ->withTimestamps();
    }
}
