<?php

namespace App\Policies;

use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view.customers');
    }

    public function view(User $user, User $customer): bool
    {
        return $user->can('view.customers');
    }

    public function create(User $user): bool
    {
        return $user->can('edit.customers');
    }

    public function update(User $user, User $customer): bool
    {
        return $user->can('edit.customers');
    }

    public function delete(User $user, User $customer): bool
    {
        return $user->can('delete.customers');
    }

    public function toggleStatus(User $user, User $customer): bool
    {
        return $user->can('toggle.customer-status');
    }
}
