<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Recruitment\Models\CandidateLog;

class CandidateLogsRepository extends BaseRepository
{
    public function getModelClass()
    {
        return CandidateLog::class;
    }
}
