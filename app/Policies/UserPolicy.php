<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function updateRole(User $user, User $model): bool
    {
        return $user->isAdmin() && $user->id !== $model->id;
    }
}
