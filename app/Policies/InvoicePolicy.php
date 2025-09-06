<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InvoicePolicy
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
     * Can the user list all invoices?
     */
    public function viewAny(User $user): bool
    {
        // Finance and admins can list, teachers can view but not list all
        return $user->hasAnyRole(['admin','finance']);
    }

    /**
     * Can the user view a specific invoice?
     */
    public function view(User $user, Invoice $invoice): bool
    {
        // Finance and admins in tenant
        if ($user->hasAnyRole(['admin','finance'])) {
            return $user->tenant_id === $invoice->tenant_id;
        }
        // Student may view their own invoice
        if ($user->hasRole('student')) {
            return $invoice->student_id === $user->id;
        }
        return false;
    }

    /**
     * Can the user create an invoice?
     */
    public function create(User $user): bool
    {
        // Only finance and admins
        return $user->hasAnyRole(['admin','finance']);
    }

    /**
     * Can the user update an invoice?
     */
    public function update(User $user, Invoice $invoice): bool
    {
        // Only finance in the same tenant
        return $user->hasRole('finance')
            && $user->tenant_id === $invoice->tenant_id;
    }

    /**
     * Can the user delete an invoice?
     */
    public function delete(User $user, Invoice $invoice): bool
    {
        // Only admins
        return $user->hasRole('admin')
            && $user->tenant_id === $invoice->tenant_id;
    }
}
