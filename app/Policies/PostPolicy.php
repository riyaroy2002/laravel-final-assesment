<?php

namespace App\Policies;

use App\Models\{Post,User};

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Admin') || $user->hasRole('User');
    }

    public function view(User $user, Post $post): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Admin') || $user->hasRole('User');
    }

    public function update(User $user, Post $post): bool
    {
        return $user->hasRole('Admin') || $user->id === $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->hasRole('Admin') || $user->id === $post->user_id;
    }
}
