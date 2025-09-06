<?php

namespace App\Policies;

use App\Models\ExamResult;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExamResultPolicy {
    use HandlesAuthorization;

    /**
    * Super‑admins bypass all checks.
    */

    public function before( User $user, $ability ) {
        if ( $user->hasRole( 'super-admin' ) ) {
            return true;
        }
    }

    /**
    * Can the user list all exam results?
    */

    public function viewAny( User $user ): bool {
        // Teachers and admins can see all results
        return $user->hasAnyRole( [ 'admin', 'teacher' ] );
    }

    /**
    * Can the user view a specific exam result?
    */

    public function view( User $user, ExamResult $result ): bool {
        // A student can view only their own result
        if ( $user->hasRole( 'student' ) ) {
            return $result->student_id === $user->id;
        }
        // Teachers and admins within the tenant can view any
        return $user->hasAnyRole( [ 'admin', 'teacher' ] )
        && $user->tenant_id === $result->tenant_id;
    }

    /**
    * Can the user create ( record ) an exam result?
    */

    public function create( User $user ): bool {
        // Only teachers and admins
        return $user->hasAnyRole( [ 'admin', 'teacher' ] );
    }

    /**
    * Can the user update an existing exam result?
    */

    public function update( User $user, ExamResult $result ): bool {
        // Only teachers and admins in same tenant
        return $user->hasAnyRole( [ 'admin', 'teacher' ] )
        && $user->tenant_id === $result->tenant_id;
    }

    /**
    * Can the user delete an exam result?
    */

    public function delete( User $user, ExamResult $result ): bool {
        // Only admins
        return $user->hasRole( 'admin' )
        && $user->tenant_id === $result->tenant_id;
    }
}
