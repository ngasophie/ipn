<?php

namespace Module\Common\Repositories;

use App\Repositories\Base\BaseRepository;
use App\Support\Traits\BasicFetchQueriesTrait;
use Module\Common\Models\EmpPosition;

class EmpPositionRepository extends BaseRepository
{
    use BasicFetchQueriesTrait;

    public function getModelClass()
    {
        return EmpPosition::class;
    }
}
