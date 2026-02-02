<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->tenant_id === $order->tenant_id || $user->hasRole(config('roles.platform.platform_admin')) || $user->hasRole(config('roles.platform.saas_owner'));
    }

    public function create(User $user): bool
    {
        return $user->hasRole(config('roles.tenant.admin_cabang')) || $user->hasRole(config('roles.platform.platform_admin'));
    }

    public function submit(User $user, Order $order): bool
    {
        return $user->hasRole(config('roles.tenant.admin_cabang'), $user->tenant_id) && $order->status === 'DRAFT';
    }

    public function approvePusat(User $user, Order $order): bool
    {
        return $user->hasRole(config('roles.tenant.super_admin'), $user->tenant_id) || $user->hasRole(config('roles.platform.platform_admin')) || $user->hasRole(config('roles.platform.saas_owner'));
    }

    public function update(User $user, Order $order): bool
    {
        return $user->hasRole(config('roles.tenant.admin_cabang'), $user->tenant_id) || $user->hasRole(config('roles.platform.platform_admin'));
    }
}
