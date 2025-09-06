<?php

namespace App\Policies;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExamPolicy {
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
    * Who can list exams?
    */

    public function viewAny( User $user ): bool {
        // Admins and teachers should see all exams.
        return $user->hasAnyRole( [ 'admin', 'teacher', 'student' ] );
    }

    /**
    * Who can view a specific exam?
    */

    public function view( User $user, Exam $exam ): bool {
        // Students see only if they’re enrolled in that class.
        if ( $user->hasRole( 'student' ) ) {
            return $exam->class
            ->enrollments()
            ->where( 'student_id', $user->id )
            ->exists();
        }

        // Teachers and admins within the tenant can view.
        return $user->hasAnyRole( [ 'admin', 'teacher' ] )
        && $user->tenant_id === $exam->tenant_id;
    }

    /**
    * Who can create an exam?
    */

    public function create( User $user ): bool {
        // Only admins and teachers.
        return $user->hasAnyRole( [ 'admin', 'teacher' ] );
    }

    /**
    * Who can update an exam?
    */

    public function update( User $user, Exam $exam ): bool {
        return $user->hasAnyRole( [ 'admin', 'teacher' ] )
        && $user->tenant_id === $exam->tenant_id;
    }

    /**
    * Who can delete an exam?
    */

    public function delete( User $user, Exam $exam ): bool {
        // Maybe only admins?
        return $user->hasRole( 'admin' )
        && $user->tenant_id === $exam->tenant_id;
    }
}
