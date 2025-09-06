<?php

namespace App\Policies;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TeacherPolicy
{
    use HandlesAuthorization;

    /**
     * Super‑admins bypass all checks.
     */
    public function before(User $user, $ability)
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }
    }

    /**
     * Can the user list all teachers?
     */
    public function viewAny(User $user): bool
    {
        // Only admins can list teachers
        return $user->hasRole('admin');
    }

    /**
     * Can the user view a specific teacher record?
     */
    public function view(User $user, Teacher $teacher): bool
    {
        // Admins can view any; a teacher can view their own profile
        return $user->hasRole('admin')
            || ($user->hasRole('teacher') && $teacher->user_id === $user->id);
    }

    /**
     * Can the user create a teacher record?
     */
    public function create(User $user): bool
    {
        // Only admins may add teachers
        return $user->hasRole('admin');
    }

    /**
     * Can the user update a teacher record?
     */
    public function update(User $user, Teacher $teacher): bool
    {
        // Admins may update any; a teacher may update their own profile
        return $user->hasRole('admin')
            || ($user->hasRole('teacher') && $teacher->user_id === $user->id);
    }

    /**
     * Can the user delete a teacher record?
     */
    public function delete(User $user, Teacher $teacher): bool
    {
        // Only admins may delete teacher records
        return $user->hasRole('admin');
    }
}
