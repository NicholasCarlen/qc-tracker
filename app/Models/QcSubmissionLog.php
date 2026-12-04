<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QcSubmissionLog extends Model
{
    protected $fillable = [
        'qc_submission_id',
        'user_id',
        'from_status',
        'to_status',
        'revision_number',
        'feedback',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(QcSubmission::class, 'qc_submission_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
