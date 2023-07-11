<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Recruitment\Models\CandidateAppointment;

class CandidateAppointmentsRepository extends BaseRepository
{
    public function getModelClass()
    {
        return CandidateAppointment::class;
    }

    public function getByType(int $candidateId, string $type)
    {
        return $this->_model
            ->where('candidate_id', $candidateId)
            ->where('type', $type)
            ->first();
    }
}
