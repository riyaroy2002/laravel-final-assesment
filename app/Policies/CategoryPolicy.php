<?php

namespace App\Policies;

use App\Models\{User,Category};

class CategoryPolicy
{
    public function viewAny(User $user)
    {
        return $user->hasRole('Admin');
    }

    public function view(User $user): bool
    {
        return true;
    }

    public function create(User $user)
    {
        return $user->hasRole('Admin');
    }

    public function update(User $user, Category $category)
    {
        return $user->hasRole('Admin');
    }

    public function delete(User $user, Category $category)
    {
        return $user->hasRole('Admin');
    }
}
