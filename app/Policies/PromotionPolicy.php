<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Promotion;

class PromotionPolicy
{
    public function create(User $user)
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Promotion $promotion)
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Promotion $promotion)
    {
        return $user->hasRole('admin');
    }
}
