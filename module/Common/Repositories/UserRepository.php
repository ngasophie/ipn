<?php

namespace Module\Common\Repositories;

use App\Repositories\Base\BaseRepository;
use App\Support\Traits\BasicFetchQueriesTrait;
use Module\Common\Models\User;

class UserRepository extends BaseRepository
{
    use BasicFetchQueriesTrait;

    public function getModelClass()
    {
        return User::class;
    }
}
