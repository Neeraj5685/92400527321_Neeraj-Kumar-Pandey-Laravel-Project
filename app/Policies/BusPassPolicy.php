<?php

namespace App\Policies;

use App\Models\BusPass;
use App\Models\User;

class BusPassPolicy
{
    /**
     * Determine whether the user can view the bus pass.
     */
    public function view(User $user, BusPass $busPass): bool
    {
        return $user->isAdmin() || ($busPass->application && $user->id === $busPass->application->user_id);
    }

    /**
     * Determine whether the user can request renewal for the bus pass.
     */
    public function renew(User $user, BusPass $busPass): bool
    {
        if (!$busPass->application || $user->id !== $busPass->application->user_id) {
            return false;
        }

        // Cannot renew revoked passes
        if ($busPass->isRevoked()) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can update/revoke the bus pass.
     */
    public function update(User $user, BusPass $busPass): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the bus pass.
     */
    public function delete(User $user, BusPass $busPass): bool
    {
        return $user->isAdmin();
    }
}
