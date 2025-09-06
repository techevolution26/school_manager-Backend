<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'tenant_id', 'name', 'email', 'password', 'role', 'status'
    ];

    protected $hidden = [ 'password', 'remember_token' ];

    // If you use roles pivot, define relationship here.

    public function roles() {
        // Use explicit pivot table name 'role_user' ( yours )
        return $this->belongsToMany( Role::class, 'role_user' )
        ->withPivot( 'tenant_id' )   // allow tenant scoping
        ->withTimestamps();
    }

    /**
    * Check role optionally scoped to a tenant id ( or currentTenant by default )
    */

    public function hasRole( string $name, $tenantId = null ): bool {
        // if single role column exists, keep the fallback
        if ( isset( $this->role ) && $this->role ) {
            return $this->role === $name;
        }

        $tenantId = $tenantId ?? ( app()->has( 'currentTenant' ) ? app( 'currentTenant' )->id : null );

        $query = $this->roles()->where( 'name', $name );
        if ( $tenantId !== null ) $query->wherePivot( 'tenant_id', $tenantId );

        return $query->exists();
    }

    public function hasAnyRole( array $names, $tenantId = null ): bool {
        if ( isset( $this->role ) && $this->role ) {
            return in_array( $this->role, $names, true );
        }

        $tenantId = $tenantId ?? ( app()->has( 'currentTenant' ) ? app( 'currentTenant' )->id : null );

        $query = $this->roles()->whereIn( 'name', $names );
        if ( $tenantId !== null ) $query->wherePivot( 'tenant_id', $tenantId );

        return $query->exists();
    }
}
