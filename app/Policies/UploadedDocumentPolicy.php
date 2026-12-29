<?php

namespace App\Policies;

use App\Models\ApplicationRequest;
use App\Models\UploadedDocument;
use App\Models\User;

class UploadedDocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, UploadedDocument $uploadedDocument): bool
    {
        return $user->isAdmin()
            || (int) $uploadedDocument->applicationRequest?->user_id === (int) $user->id;
    }

    public function create(User $user, ?ApplicationRequest $applicationRequest = null): bool
    {
        if ($applicationRequest === null) {
            return true;
        }

        return $user->isAdmin() || (int) $applicationRequest->user_id === (int) $user->id;
    }

    public function update(User $user, UploadedDocument $uploadedDocument): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, UploadedDocument $uploadedDocument): bool
    {
        return $user->isAdmin()
            || (int) $uploadedDocument->applicationRequest?->user_id === (int) $user->id;
    }
}
