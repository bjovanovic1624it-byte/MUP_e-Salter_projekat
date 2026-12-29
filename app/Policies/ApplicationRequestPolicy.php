<?php

namespace App\Policies;

use App\Models\ApplicationRequest;
use App\Models\User;

class ApplicationRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ApplicationRequest $applicationRequest): bool
    {
        return $user->isAdmin() || (int) $applicationRequest->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ApplicationRequest $applicationRequest): bool
    {
        return $user->isAdmin() || (int) $applicationRequest->user_id === (int) $user->id;
    }

    public function delete(User $user, ApplicationRequest $applicationRequest): bool
    {
        return $user->isAdmin() || (int) $applicationRequest->user_id === (int) $user->id;
    }
}
