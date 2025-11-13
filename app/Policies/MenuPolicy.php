<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'manager', 'staff']);
    }

    public function view(User $user, Menu $menu): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        // Admins can always create
        if ($user->hasRole('admin')) {
            return true;
        }

        // Managers or staff must have an assigned restaurant
        return $user->hasAnyRole(['manager', 'staff']) && isset($user->restaurant_id);
    }


    public function update(User $user, Menu $menu): bool
    {
        if ($user->hasRole('admin')) return true;
        return $user->restaurant_id === $menu->restaurant_id;
    }

    public function delete(User $user, Menu $menu): bool
    {
        if ($user->hasRole('admin')) return true;
        return $user->restaurant_id === $menu->restaurant_id;
    }

}
