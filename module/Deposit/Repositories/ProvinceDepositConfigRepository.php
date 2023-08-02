<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\ProvinceDepositConfig;

class ProvinceDepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return ProvinceDepositConfig::class;
    }

}
