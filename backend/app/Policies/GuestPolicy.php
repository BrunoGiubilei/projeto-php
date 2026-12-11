<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Guest;
use App\Models\User;

class GuestPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Guest $guest): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::Operator], true);
    }

    public function update(User $user, Guest $guest): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::Operator], true);
    }

    public function delete(User $user, Guest $guest): bool
    {
        return $user->role === UserRole::Admin;
    }
}
