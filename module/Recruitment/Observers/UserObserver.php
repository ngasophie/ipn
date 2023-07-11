<?php

namespace Module\Recruitment\Observers;

use Module\Recruitment\Models\CandidateLog;
use Module\Recruitment\Models\User;
use Module\Recruitment\Repositories\CandidateLogRepository;

class UserObserver
{
    /**
     * Handle events after all transactions are committed.
     */
    public bool $afterCommit                = true;
    public static array $observerAttributes = [
        'phone',
        'device_id',
        'status',
    ];
    private CandidateLogRepository $candidateLogRepository;

    public function __construct(
        CandidateLogRepository $candidateLogRepository,
    ) {
        $this->candidateLogRepository = $candidateLogRepository;
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $action     = CandidateLog::ACTION__CREATE_USER;
        $dataInsert = [
            'user_id'      => $user->id,
            'candidate_id' => 0,
            'action'       => $action,
            'desc'         => __("recruitment::candidate_logs.desc.$action"),
            'old_value'    => null,
            'new_value'    => $user->id,
            'column'       => 'id',
            'created_by'   => $user->created_by,
        ];

        $this->candidateLogRepository->create($dataInsert);
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        $originData = $user->getOriginal();
        $updateData = $user->getAttributes();
        foreach ($updateData as $column => $value) {
            if (in_array($column, self::$observerAttributes) && $value != $originData[$column]) {
                $dataLog = [
                    'user_id'      => $user->id,
                    'candidate_id' => 0,
                    'action'       => $this->mapColumnWithAction($column),
                    'old_value'    => $originData[$column],
                    'new_value'    => $value,
                    'column'       => $column,
                    'created_by'   => $user->updated_by,
                ];

                $this->candidateLogRepository->create($dataLog);
            }
        }
    }

    public function mapColumnWithAction($column): string
    {
        return match ($column) {
            'phone'     => CandidateLog::ACTION__UPDATE_USER_PHONE,
            'device_id' => CandidateLog::ACTION__UPDATE_USER_DEVICE_ID,
            'status'    => CandidateLog::ACTION__UPDATE_USER_STATUS,
            default     => CandidateLog::ACTION__UPDATE_USER_INFO,
        };
    }
}
