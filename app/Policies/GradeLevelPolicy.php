<?php

namespace App\Policies;

use App\Models\GradeLevel;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GradeLevelPolicy {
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
    * Can the user list grade levels?
    */

    public function viewAny( User $user ): bool {
        // Admins and teachers can view the list
        return $user->hasAnyRole( [ 'admin', 'teacher' ] );
    }

    /**
    * Can the user view a specific grade level?
    */

    public function view( User $user, GradeLevel $gradeLevel ): bool {
        // Same-tenant check ( TenantScope already handles queries,
        // but we enforce here too )
        return $user->tenant_id === $gradeLevel->tenant_id
        && $user->hasAnyRole( [ 'admin', 'teacher', 'student' ] );
    }

    /**
    * Can the user create new grade levels?
    */

    public function create( User $user ): bool {
        // Only admins can create grade levels
        return $user->hasRole( 'admin' );
    }

    /**
    * Can the user update an existing grade level?
    */

    public function update( User $user, GradeLevel $gradeLevel ): bool {
        return $user->hasRole( 'admin' )
        && $user->tenant_id === $gradeLevel->tenant_id;
    }

    /**
    * Can the user delete a grade level?
    */

    public function delete( User $user, GradeLevel $gradeLevel ): bool {
        // Maybe restrict deletion to super-admins only?
        return $user->hasRole( 'super-admin' );
    }
}
