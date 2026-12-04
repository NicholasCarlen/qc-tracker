<?php

namespace App\Models;

use App\Enums\QcStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QcSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'division',
        'asset_url',
        'attachment_path',
        'deadline',
        'revision_number',
        'status',
        'notes',
    ];

    protected $attributes = [
        'status' => 'draft',
        'revision_number' => 1,
    ];

    protected function casts(): array
    {
        return [
            'status' => QcStatus::class,
            'deadline' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(QcSubmissionLog::class);
    }
}
