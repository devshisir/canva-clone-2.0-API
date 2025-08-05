<?php

namespace App\Policies;

use App\Models\Lowerthird;
use App\Models\User;

class LowerthirdPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Lowerthird $lowerthird): bool
    {
        return $user->id === $lowerthird->parent->user_id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Lowerthird $lowerthird): bool
    {
        return $user->id === $lowerthird->parent->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Lowerthird $lowerthird): bool
    {
        return $user->id === $lowerthird->parent->user_id;
    }
}