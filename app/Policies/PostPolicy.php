<?php

namespace App\Policies;

use App\Models\User;

class PostPolicy extends PortalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
