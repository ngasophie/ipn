<?php

namespace Module\Common\Services;

use Module\Common\Repositories\UserWorkTypeRepository;

class UserWorkTypeService extends BaseService
{
    public function getRepo()
    {
        return UserWorkTypeRepository::class;
    }
}
