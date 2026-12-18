<?php

namespace App\Policies;

use App\Models\QcSubmission;
use App\Models\User;

class QcSubmissionPolicy
{
    public function reviewAny(User $user): bool
    {
        return $user->role === 'reviewer';
    }

    public function view(User $user, QcSubmission $sub): bool
    {
        return $user->id === $sub->user_id || $user->role === 'reviewer';
    }

    public function submit(User $user, QcSubmission $sub): bool
    {
        return $user->id === $sub->user_id;
    }

    public function review(User $user, QcSubmission $sub): bool
    {
        return $user->role === 'reviewer';
    }
}
