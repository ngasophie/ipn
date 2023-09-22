<?php

namespace App\Repositories\ErpUserWorkType;

use App\Models\Erp\ErpUserWorkType;
use App\Repositories\Base\BaseRepository;
use App\Support\Traits\BasicFetchQueriesTrait;

class ErpUserWorkTypeRepository extends BaseRepository
{
    use BasicFetchQueriesTrait;

    public function getModelClass()
    {
        return ErpUserWorkType::class;
    }
}
