<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function view(User $user, Invoice $invoice): bool
    {
        // tenant scoped by global scope; allow if user belongs to same tenant
        return $user->tenant_id === $invoice->tenant_id || $user->hasRole(config('roles.platform.platform_admin')) || $user->hasRole(config('roles.platform.saas_owner'));
    }

    public function create(User $user): bool
    {
        // Only Finance or Super Admin can create invoices
        return $user->hasRole(config('roles.tenant.finance')) || $user->hasRole(config('roles.platform.saas_owner')) || $user->hasRole(config('roles.platform.platform_admin'));
    }

    public function update(User $user, Invoice $invoice): bool
    {
        // allow finance and super admin
        return $user->hasRole(config('roles.tenant.finance')) || $user->hasRole(config('roles.platform.saas_owner')) || $user->hasRole(config('roles.platform.platform_admin'));
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('Super Admin') || $user->hasRole('Platform Admin');
    }
}
