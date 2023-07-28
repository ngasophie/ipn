<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\StationDepositConfig;

class StationDepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return StationDepositConfig::class;
    }

}
