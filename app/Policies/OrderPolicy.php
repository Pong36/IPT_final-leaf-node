<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage orders') || $user->can('place orders');
    }

    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->can('place orders');
    }

    public function update(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function manageStatus(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }
}
