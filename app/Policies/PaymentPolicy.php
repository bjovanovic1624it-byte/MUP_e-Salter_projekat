<?php

namespace App\Policies;

use App\Models\ApplicationRequest;
use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->isAdmin()
            || (int) $payment->applicationRequest?->user_id === (int) $user->id;
    }

    public function create(User $user, ?ApplicationRequest $applicationRequest = null): bool
    {
        if ($applicationRequest === null) {
            return true;
        }

        return $user->isAdmin() || (int) $applicationRequest->user_id === (int) $user->id;
    }

    public function update(User $user, Payment $payment): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $user->isAdmin();
    }
}
