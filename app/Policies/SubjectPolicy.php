<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SubjectPolicy {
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
    * Can the user view any subjects?
    */

    public function viewAny( User $user ): bool {
        // Admins and teachers can list subjects
        return $user->hasAnyRole( [ 'admin', 'teacher' ] );
    }

    /**
    * Can the user view a single subject?
    */

    public function view( User $user, Subject $subject ): bool {
        return $user->tenant_id === $subject->tenant_id
        && $user->hasAnyRole( [ 'admin', 'teacher', 'student' ] );
    }

    /**
    * Can the user create a subject?
    */

    public function create( User $user ): bool {
        // Only admins can create
        return $user->hasRole( 'admin' );
    }

    /**
    * Can the user update a subject?
    */

    public function update( User $user, Subject $subject ): bool {
        return $user->hasRole( 'admin' )
        && $user->tenant_id === $subject->tenant_id;
    }

    /**
    * Can the user delete a subject?
    */

    public function delete( User $user, Subject $subject ): bool {
        // Only admins or super‑admins
        return $user->hasAnyRole( [ 'admin', 'super-admin' ] )
        && $user->tenant_id === $subject->tenant_id;
    }
}
