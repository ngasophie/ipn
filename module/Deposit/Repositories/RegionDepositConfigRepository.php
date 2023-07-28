<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\RegionDepositConfig;

class RegionDepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return RegionDepositConfig::class;
    }

}
