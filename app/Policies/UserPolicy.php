<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy {
    use HandlesAuthorization;

    /**
    * Determine whether the admin can approve pending users.
    */

    public function approve( User $authUser, ?User $user = null ): bool {
        $tenantId = app()->has( 'currentTenant' ) ? app( 'currentTenant' )->id : null;

        // If approving a specific user, ensure same tenant
        if ( $user ) {
            return ( $authUser->hasRole( 'admin', $tenantId ) || $authUser->hasRole( 'teacher', $tenantId ) )
            && $authUser->tenant_id === $user->tenant_id;
        }

        // fallback: global approval permission ( tenant-scoped )
        return $authUser->hasRole( 'admin', $tenantId ) || $authUser->hasRole( 'teacher', $tenantId );
    }

    /**
    * Determine whether the user can view any models.
    */

    public function viewAny( User $user ): bool {
        return false;
    }

    /**
    * Determine whether the user can view the model.
    */

    public function view( User $user, User $model ): bool {
        return false;
    }

    /**
    * Determine whether the user can create models.
    */

    public function create( User $user ): bool {
        return false;
    }

    /**
    * Determine whether the user can update the model.
    */

    public function update( User $user, User $model ): bool {
        return false;
    }

    /**
    * Determine whether the user can delete the model.
    */

    public function delete( User $user, User $model ): bool {
        return false;
    }

    /**
    * Determine whether the user can restore the model.
    */

    public function restore( User $user, User $model ): bool {
        return false;
    }

    /**
    * Determine whether the user can permanently delete the model.
    */

    public function forceDelete( User $user, User $model ): bool {
        return false;
    }
}
