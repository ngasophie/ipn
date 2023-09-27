<?php

namespace Module\Common\Repositories;

use App\Repositories\Base\BaseRepository;
use App\Support\Traits\BasicFetchQueriesTrait;
use Module\Common\Models\MasterProfile;

class MasterProfileRepository extends BaseRepository
{
    use BasicFetchQueriesTrait;

    public function getModelClass()
    {
        return MasterProfile::class;
    }
}
