<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use App\Support\Traits\BasicFetchQueriesTrait;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Models\CandidateLog;

class CandidateLogRepository extends BaseRepository
{
    use BasicFetchQueriesTrait;

    /**
     * @var CandidateLog
     */
    protected $_model;

    public function getModelClass()
    {
        return CandidateLog::class;
    }

    public function createCandidateLog($data)
    {
        $data['created_by'] = \Auth::id();

        return $this->_model->create($data);
    }

    /**
     * @param mixed $old old value
     * @param mixed $new new value
     * @param mixed $column reference or changed column
     *
     * @throws \Throwable
     */
    public function saveCandidateLog(Candidate $candidate, $action, $desc, $new, $old = null, $column = null): ?CandidateLog
    {
        $attributes = [
            'user_id'      => $candidate->user_id,
            'candidate_id' => $candidate->id,
            'action'       => $action,
            'desc'         => $desc,
            'old_value'    => $old,
            'new_value'    => $new,
            'column'       => $column,
            'created_by'   => \Auth::id(),
        ];

        return $this->_model->create($attributes);
    }

    public function addCandidateReviewLog($candidate, $candidateReviewNew, $candidateReviewIdOld)
    {
        $dataCandidateLog = [
            'user_id'      => $candidate->user_id,
            'candidate_id' => $candidate->id,
            'action'       => CandidateLog::ACTION_CREATE_CANDIDATE_REVIEW,
            'desc'         => __('recruitment::candidate_logs.desc.'.CandidateLog::ACTION_CREATE_CANDIDATE_REVIEW, [
                'work_experience'      => __('attributes.candidate_review.'.$candidateReviewNew['work_experience']),
                'work_form'            => __('attributes.candidate_review.'.$candidateReviewNew['work_form']),
                'origin'               => __('attributes.candidate_review.'.$candidateReviewNew['origin']),
                'desired_salary'       => $candidateReviewNew['desired_salary'],
                'family_circumstances' => $candidateReviewNew['family_circumstances'],
                'overall_rating'       => $candidateReviewNew['overall_rating'],
            ]),
            'old_value'    => $candidateReviewIdOld,
            'new_value'    => $candidateReviewNew->id,
        ];

        return $this->createCandidateLog($dataCandidateLog);
    }
}
