<?php

namespace App\Policies;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClassPolicy {
    use HandlesAuthorization;

    public function before( User $user, $ability ) {
        if ( $user->hasRole( 'super-admin' ) ) {
            return true;
        }
    }

    public function viewAny( User $user ): bool {
        return $user->hasAnyRole( [ 'admin', 'teacher' ] );
    }

    public function view( User $user, SchoolClass $class ): bool {
        return $user->tenant_id === $class->tenant_id
        && $user->hasAnyRole( [ 'admin', 'teacher', 'guardian', 'student' ] );
    }

    public function create( User $user ): bool {
        return $user->hasRole( 'admin' );
    }

    public function update( User $user, SchoolClass $class ): bool {
        return $user->hasRole( 'admin' ) && $user->tenant_id === $class->tenant_id;
    }

    public function delete( User $user, SchoolClass $class ): bool {
        return $user->hasAnyRole( [ 'super-admin', 'admin' ] ) && $user->tenant_id === $class->tenant_id;
    }
}
