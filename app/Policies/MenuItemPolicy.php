<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MenuItem;

class MenuItemPolicy
{
    public function create(User $user)
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function update(User $user, MenuItem $menuItem)
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function delete(User $user, MenuItem $menuItem)
    {
        return $user->hasRole('admin');
    }
}
