<?php

namespace App\Policies;

use App\Models\QcSubmission;
use App\Models\User;

class QcSubmissionPolicy
{
    public function submit(User $user, QcSubmission $sub): bool
    {
        return $user->id === $sub->user_id;
    }

    public function review(User $user, QcSubmission $sub): bool
    {
        return $user->role === 'reviewer';
    }
}
