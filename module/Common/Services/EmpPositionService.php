<?php

namespace Module\Common\Services;

use Module\Common\Repositories\EmpPositionRepository;

class EmpPositionService extends BaseService
{
    public function getRepo()
    {
        return EmpPositionRepository::class;
    }
}
