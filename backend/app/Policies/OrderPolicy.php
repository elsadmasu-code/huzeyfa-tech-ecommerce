<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view.orders');
    }

    public function view(User $user, Order $order): bool
    {
        // Users can view their own orders, admins can view all
        return $order->user_id === $user->id || $user->can('view.orders');
    }

    public function create(User $user): bool
    {
        // Any authenticated user can create an order
        return true;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->can('edit.orders');
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->can('delete.orders');
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->can('manage.order-status');
    }
}
