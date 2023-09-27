<?php

namespace Module\Common\Services;

use Module\Common\Repositories\UserRepository;

class UserService extends BaseService
{
    public function getRepo()
    {
        return UserRepository::class;
    }
}
