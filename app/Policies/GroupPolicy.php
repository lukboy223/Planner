<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    /**
     * Determine whether the user can view the group (must be a member).
     */
    public function view(User $user, Group $group): bool
    {
        return $group->hasMember($user);
    }

    /**
     * Determine whether the user can create groups.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the group (owner only).
     */
    public function update(User $user, Group $group): bool
    {
        return $group->owner_id === $user->id;
    }

    /**
     * Determine whether the user can delete the group (owner only).
     */
    public function delete(User $user, Group $group): bool
    {
        return $group->owner_id === $user->id;
    }

    /**
     * Determine whether the user can leave the group (members who are not the owner).
     */
    public function leave(User $user, Group $group): bool
    {
        return $group->owner_id !== $user->id && $group->hasMember($user);
    }
}
