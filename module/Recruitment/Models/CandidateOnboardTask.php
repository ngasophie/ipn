<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateOnboardTask extends Model
{
    protected $table = 'candidate_onboard_tasks';

    protected $fillable = [
        'candidate_id',
        'alias',
        'status',
        'additional_info',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'additional_info' => 'json',
    ];

    public const STATUS_PENDING   = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED    = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    public function isPending(): bool
    {
        return self::STATUS_PENDING == $this->status;
    }

    public function isFailed(): bool
    {
        return self::STATUS_FAILED == $this->status;
    }

    public function isDone(): bool
    {
        return self::STATUS_COMPLETED == $this->status || self::STATUS_CANCELLED == $this->status;
    }

    public function candidate(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
