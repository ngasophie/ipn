<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Module\Recruitment\Models\CandidateOnboardTask;

/** @property CandidateOnboardTask $_model */
class CandidateOnboardTaskRepository extends BaseRepository
{
    public function getModelClass()
    {
        return CandidateOnboardTask::class;
    }

    public function findCandidateOnboardTask($candidateId, $alias): ?CandidateOnboardTask
    {
        $query = $this->_model->where('candidate_id', $candidateId);
        if ($alias) {
            $query->where('alias', $alias);
        }

        return $query->first();
    }

    /**
     * @return Collection<CandidateOnboardTask>
     */
    public function getCandidateOnboardTasks($candidateId, $filters = [])
    {
        $query = $this->_model
            ->where('candidate_id', $candidateId);

        if (!empty($filters['alias'])) {
            $query->where('alias', $filters['alias']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->get();
    }
}
