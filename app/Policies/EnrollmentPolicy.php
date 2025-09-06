<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EnrollmentPolicy
{
    use HandlesAuthorization;

    /**
     * Before hook: super‑admins bypass all checks.
     */
    public function before(User $user, $ability)
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }
    }

    /**
     * Can the user view any enrollments?
     */
    public function viewAny(User $user): bool
    {
        // Admins and teachers can list all enrollments
        return $user->hasAnyRole(['admin','teacher']);
    }

    /**
     * Can the user view a specific enrollment?
     */
    public function view(User $user, Enrollment $enrollment): bool
    {
        // Teachers and admins may view any; students may view their own
        if ($user->hasAnyRole(['admin','teacher'])) {
            return $user->tenant_id === $enrollment->tenant_id;
        }

        if ($user->hasRole('student')) {
            return $enrollment->student_id === $user->id;
        }

        return false;
    }

    /**
     * Can the user create (enroll) a student?
     */
    public function create(User $user): bool
    {
        // Only admins and teachers
        return $user->hasAnyRole(['admin','teacher']);
    }

    /**
     * Can the user update an enrollment?
     */
    public function update(User $user, Enrollment $enrollment): bool
    {
        // Only admins and teachers in the same tenant
        return $user->hasAnyRole(['admin','teacher'])
            && $user->tenant_id === $enrollment->tenant_id;
    }

    /**
     * Can the user delete an enrollment?
     */
    public function delete(User $user, Enrollment $enrollment): bool
    {
        // Only admins
        return $user->hasRole('admin')
            && $user->tenant_id === $enrollment->tenant_id;
    }
}
