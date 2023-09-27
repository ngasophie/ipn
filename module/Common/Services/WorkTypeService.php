<?php

namespace Module\Common\Services;

use Module\Common\Repositories\WorkTypeRepository;

class WorkTypeService extends BaseService
{
    public function getRepo()
    {
        return WorkTypeRepository::class;
    }
}
