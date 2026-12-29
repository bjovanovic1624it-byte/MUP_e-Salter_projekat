<?php

namespace App\Policies;

use App\Models\ApplicationRequest;
use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin()
            || (int) $appointment->applicationRequest?->user_id === (int) $user->id;
    }

    public function create(User $user, ?ApplicationRequest $applicationRequest = null): bool
    {
        if ($applicationRequest === null) {
            return true;
        }

        return $user->isAdmin() || (int) $applicationRequest->user_id === (int) $user->id;
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin()
            || (int) $appointment->applicationRequest?->user_id === (int) $user->id;
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin()
            || (int) $appointment->applicationRequest?->user_id === (int) $user->id;
    }
}
