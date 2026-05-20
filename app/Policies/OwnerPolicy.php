<?php

namespace App\Policies;

use App\Models\Owner;
use App\Models\User;

class OwnerPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Owner $owner): bool
    {
        return $user->type === 'admin'
            || $owner->user_id === $user->id;
    }

    public function update(User $user, Owner $owner): bool
    {
        return $user->type === 'admin';
    }

    public function delete(User $user, Owner $owner): bool
    {
        return $user->type === 'admin';
    }

    public function create(User $user): bool
    {
        return true;
    }
}
