<?php

namespace Module\Recruitment\Services\Candidate;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Http\Resources\CandidateLogResource;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Models\CandidateLog;
use Module\Recruitment\Repositories\CandidateLogsRepository;
use Module\Recruitment\Repositories\CandidateRepository;
use Module\Recruitment\Supports\Enums\CandidateStatus;

class CandidateLogService
{
    protected $candidateRepository;
    protected $candidateLogRepository;

    public function __construct(
        CandidateRepository $candidateRepository,
        CandidateLogsRepository $candidateLogRepository
    ) {
        $this->candidateRepository    = $candidateRepository;
        $this->candidateLogRepository = $candidateLogRepository;
    }

    /**
     * @param Collection<CandidateLog> $logs
     *
     * @return array<string>
     */
    public function formatCandidateLogs(Candidate $candidate, $logs)
    {
        if (empty($logs) || $logs->isEmpty()) {
            return [];
        }

        $erpUsers = collect();

        $logsByErpUser = $logs->where('created_by', '!=', 0);
        if ($logsByErpUser->isNotEmpty()) {
            $erpUserService = resolve(\App\Contracts\ErpUserService::class);

            $erpUsers = $erpUserService
                ->getErpUserByIds($logsByErpUser->pluck('created_by')->toArray())
                ->keyBy('id');
        }

        $candidateUser = ['id' => $candidate->user_id, 'username' => '', 'fullname' => $candidate->name];

        foreach ($logs as $idx => $log) {
            $data['user'] = (0 != $log->created_by) ? $erpUsers[$log->created_by] : $candidateUser;

            switch ($log->action) {
                case CandidateLog::ACTION_REJECT:
                    $data['reason'] = $candidate->reject_reason;
                    break;
                case CandidateLog::ACTION_APPROVE:
                    if ('status' == $log->column) {
                        $log->old_value = CandidateStatus::from($log->old_value)->label();
                        $log->new_value = CandidateStatus::from($log->new_value)->label();
                    }
                    break;
                case CandidateLog::ACTION_ONBOARD:
                    // ...
                default:
                    break;
            }

            $logs[$idx] = CandidateLogResource::make($log)->additional($data)->resolve();
        }

        return $logs->collapse()->toArray();
    }

    public function addNoteCandidate($data)
    {
        $candidate = $this->candidateRepository->find($data['candidate_id']);
        if (empty($candidate)) {
            return [
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_5000,
            ];
        }
        $dataInsert['action']       = CandidateLog::ACTION_CREATE_NOTE_CANDIDATE;
        $dataInsert['new_value']    = $data['note'];
        $dataInsert['user_id']      = $candidate->user_id ?? null;
        $dataInsert['created_by']   = Auth::id();
        $dataInsert['candidate_id'] = $candidate->id;

        $dataResult = $this->candidateLogRepository->create($dataInsert);

        if (!empty($dataResult)) {
            return $dataResult->only('id');
        } else {
            return [
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_1000,
            ];
        }
    }

    public function addLogCreateCandidate(Candidate $candidate, $createdBy = null)
    {
        $createdBy  = $createdBy ?? $candidate->created_by;
        $action     = CandidateLog::ACTION__CREATE_CANDIDATE;
        if (0 === $createdBy) {
            if (Candidate::CHANNEL_APP_GHTK_CO === $candidate->channel) {
                $desc = 'Ứng viên ứng tuyển qua app GHTK,Co!';
            } else {
                $desc = __("recruitment::candidate_logs.desc.$action");
            }
        } else {
            $desc = 'Tạo mới ứng viên';
        }
        $dataInsert = [
            'user_id'      => $candidate->user_id,
            'candidate_id' => $candidate->id,
            'action'       => $action,
            'desc'         => $desc,
            'old_value'    => null,
            'new_value'    => $candidate->id,
            'column'       => 'id',
            'created_by'   => $createdBy,
        ];

        return $this->candidateLogRepository->create($dataInsert);
    }
}
