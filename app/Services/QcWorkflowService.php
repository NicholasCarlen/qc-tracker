<?php

namespace App\Services;

use App\Enums\QcStatus;
use App\Models\QcSubmission;
use App\Models\User;

class QcWorkflowService
{
    public function submit(QcSubmission $sub, User $user): QcSubmission
    {
        $from = $sub->status;

        if ($from !== QcStatus::Draft && $from !== QcStatus::NeedsRevision) {
            abort(422, 'Only draft or revised submissions can be submitted.');
        }

        if ($from === QcStatus::NeedsRevision) {
            $sub->revision_number = $sub->revision_number + 1;
        }

        $sub->status = QcStatus::InQc;
        $sub->save();

        $sub->logs()->create([
            'user_id' => $user->id,
            'from_status' => $from->value,
            'to_status' => QcStatus::InQc->value,
            'revision_number' => $sub->revision_number,
        ]);

        return $sub;
    }

    public function requestRevision(QcSubmission $sub, User $user, ?string $feedback): QcSubmission
    {
        if ($user->role !== 'reviewer') {
            abort(403, 'Only reviewers can request a revision.');
        }

        if ($sub->status !== QcStatus::InQc) {
            abort(422, 'Only submissions in QC can be sent back for revision.');
        }

        if (trim((string) $feedback) === '') {
            abort(422, 'Feedback is required when requesting a revision.');
        }

        $from = $sub->status;

        $sub->status = QcStatus::NeedsRevision;
        $sub->save();

        $sub->logs()->create([
            'user_id' => $user->id,
            'from_status' => $from->value,
            'to_status' => QcStatus::NeedsRevision->value,
            'revision_number' => $sub->revision_number,
            'feedback' => $feedback,
        ]);

        return $sub;
    }

    public function changeStatus(QcSubmission $sub, User $user, QcStatus $to, ?string $feedback): QcSubmission
    {
        if ($user->role !== 'reviewer') {
            abort(403, 'Only reviewers can change the status.');
        }

        if ($sub->status === $to) {
            abort(422, 'The submission already has this status.');
        }

        if ($to === QcStatus::NeedsRevision && trim((string) $feedback) === '') {
            abort(422, 'Feedback is required when requesting a revision.');
        }

        $from = $sub->status;

        $sub->status = $to;
        $sub->save();

        $sub->logs()->create([
            'user_id' => $user->id,
            'from_status' => $from->value,
            'to_status' => $to->value,
            'revision_number' => $sub->revision_number,
            'feedback' => $feedback,
        ]);

        return $sub;
    }

    public function approve(QcSubmission $sub, User $user): QcSubmission
    {
        if ($user->role !== 'reviewer') {
            abort(403, 'Only reviewers can approve submissions.');
        }

        if ($sub->status !== QcStatus::InQc) {
            abort(422, 'Only submissions in QC can be approved.');
        }

        $from = $sub->status;

        $sub->status = QcStatus::Approved;
        $sub->save();

        $sub->logs()->create([
            'user_id' => $user->id,
            'from_status' => $from->value,
            'to_status' => QcStatus::Approved->value,
            'revision_number' => $sub->revision_number,
        ]);

        return $sub;
    }
}
