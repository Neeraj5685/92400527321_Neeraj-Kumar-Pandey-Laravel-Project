<?php

namespace App\Policies;

use App\Models\PassApplication;
use App\Models\User;

class PassApplicationPolicy
{
    /**
     * Determine whether the user can view the application.
     */
    public function view(User $user, PassApplication $application): bool
    {
        return $user->isAdmin() || $user->id === $application->user_id;
    }

    /**
     * Determine whether the user can update the application.
     */
    public function update(User $user, PassApplication $application): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Applicant can only edit if it is their own application and still pending
        return $user->id === $application->user_id && $application->isPending();
    }

    /**
     * Determine whether the user can delete the application.
     */
    public function delete(User $user, PassApplication $application): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $application->user_id && $application->isPending();
    }
}
