<?php

namespace Module\Recruitment\Repositories;

use App\Support\Traits\BasicFetchQueriesTrait;
use Module\Recruitment\Models\Job;

class JobRepository
{
    use BasicFetchQueriesTrait;

    protected Job $job;

    public function __construct(Job $job)
    {
        $this->job   = $job;
        $this->model = &$this->job;
    }

    public function create($data)
    {
        $job = new Job();
        $job->fill($data);
        if ($job->save()) {
            return $job->fresh();
        }

        return false;
    }

    public function update($data, $id)
    {
        $job = $this->job->find($id);
        if (!$job) {
            return false;
        }
        $job->fill($data);
        if ($job->save()) {
            return $job->fresh();
        }

        return false;
    }

    public function getListActiveJobs(array $attr = ['*'])
    {
        return $this->job->select($attr)
            ->where('status', Job::STATUS_ACTIVE)
            ->get();
    }

    public function getJobActiveById($jobId)
    {
        return $this->job->where([
            'id'     => $jobId,
            'status' => Job::STATUS_ACTIVE,
        ])->first();
    }

    public function getJobActiveByName($jobName)
    {
        return $this->job->where([
            'name'     => $jobName,
            'status'   => Job::STATUS_ACTIVE,
        ])->first();
    }
}
