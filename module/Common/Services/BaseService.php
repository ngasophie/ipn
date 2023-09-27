<?php

namespace Module\Common\Services;

abstract class BaseService
{
    protected $repo;

    /**
     * BaseRepository constructor.
     */
    public function __construct()
    {
        $this->setRepo();
    }

    /**
     * Get model.
     */
    abstract public function getRepo();

    /**
     * Set model.
     */
    public function setRepo()
    {
        $this->repo = resolve($this->getRepo());
    }

    public function handleData($data)
    {
        if (empty($data['after'])) {
            $this->repo->delete($data['before']['id']);

            return true;
        }
        if (isset($data['after']['created'])) {
            $data['after']['created']         = is_int($data['after']['created']) ? timestamp_ms_utc($data['after']['created']) : $data['after']['created'];
        }
        if (isset($data['after']['modified'])) {
            $data['after']['modified']        = is_int($data['after']['modified']) ? timestamp_ms_utc($data['after']['modified']) : $data['after']['modified'];
        }
        if (empty($data['before'])) {
            $exist = $this->repo->find($data['after']['id']);
            if (!$exist) {
                $this->repo->create($data['after']);
            }

            return true;
        }

        $this->repo->update($data['after']['id'], $data['after']);

        return true;
    }
}
