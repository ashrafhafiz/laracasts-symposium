<?php

namespace App\Policies;

use App\Models\Talk;
use App\Models\User;

class TalkPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Talk $talk): bool
    {
        return $user->id === $talk->user_id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Talk $talk): bool
    {
        return $user->id === $talk->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Talk $talk): bool
    {
        return $user->id === $talk->user_id;
    }
}
