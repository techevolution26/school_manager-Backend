<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaymentPolicy {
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
    * Can the user list all payments?
    */

    public function viewAny( User $user ): bool {
        // Finance team and admins can list all payments
        return $user->hasAnyRole( [ 'finance', 'admin' ] );
    }

    /**
    * Can the user view a specific payment?
    */

    public function view( User $user, Payment $payment ): bool {
        // Finance and admins can view any
        if ( $user->hasAnyRole( [ 'finance', 'admin' ] ) ) {
            return $user->tenant_id === $payment->tenant_id;
        }
        // A student can view their own payments
        if ( $user->hasRole( 'student' ) ) {
            return $payment->student_id === $user->id;
        }
        return false;
    }

    /**
    * Can the user create a payment?
    */

    public function create( User $user ): bool {
        // Only finance team or admins
        return $user->hasAnyRole( [ 'finance', 'admin' ] );
    }

    /**
    * Can the user update a payment?
    */

    public function update( User $user, Payment $payment ): bool {
        // Only finance team in the same tenant
        return $user->hasRole( 'finance' )
        && $user->tenant_id === $payment->tenant_id;
    }

    /**
    * Can the user delete a payment?
    */

    public function delete( User $user, Payment $payment ): bool {
        // Only admins may delete
        return $user->hasRole( 'admin' )
        && $user->tenant_id === $payment->tenant_id;
    }
}
