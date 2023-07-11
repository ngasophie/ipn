<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Recruitment\Models\JobConfig;

class JobConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return JobConfig::class;
    }

    public function getConfigByJobId(int $jobId, array $attr = ['*'])
    {
        return $this->_model->select($attr)->where('job_id', $jobId)->get();
    }

    public function getDocumentIdsByJobId($jobId)
    {
        return $this->_model
            ->where('job_id', $jobId)
            ->where('object_type', JobConfig::DOCUMENT_TYPE)
            ->get();
    }
}
