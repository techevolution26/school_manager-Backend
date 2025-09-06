<?php

namespace App\Policies;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TenantPolicy {
    use HandlesAuthorization;

    /**
    * Before hook: super‑admins bypass all checks.
    */

    public function before( User $user, $ability ) {
        if ( $user->hasRole( 'super-admin' ) ) {
            return true;
        }
    }

    /**
    * Determine whether the user can view any tenants.
    */

    public function viewAny( User $user ): bool {
        // Only admins can list tenants
        return $user->hasRole( 'admin' );
    }

    /**
    * Determine whether the user can view a specific tenant.
    */

    public function view( User $user, Tenant $tenant ): bool {
        // Admins can view any, or owners of that tenant record if you track ownership
        return $user->hasRole( 'admin' );
    }

    /**
    * Determine whether the user can create tenants.
    */

    public function create( User $user ): bool {
        // Only super‑admins or admins
        return $user->hasAnyRole( [ 'admin', 'super-admin' ] );
    }

    /**
    * Determine whether the user can update the tenant.
    */

    public function update( User $user, Tenant $tenant ): bool {
        // Only admins can update tenant settings
        return $user->hasRole( 'admin' );
    }

    /**
    * Determine whether the user can delete the tenant.
    */

    public function delete( User $user, Tenant $tenant ): bool {
        // Only super‑admins may delete a tenant
        return $user->hasRole( 'super-admin' );
    }
}
