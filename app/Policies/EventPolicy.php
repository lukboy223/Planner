<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /**
     * Determine whether the user can view the event (any member of the group).
     */
    public function view(User $user, Event $event): bool
    {
        return $event->group->hasMember($user);
    }

    /**
     * Determine whether the user can update the event (any member of the group).
     */
    public function update(User $user, Event $event): bool
    {
        return $event->group->hasMember($user);
    }

    /**
     * Determine whether the user can delete the event (any member of the group).
     */
    public function delete(User $user, Event $event): bool
    {
        return $event->group->hasMember($user);
    }
}
