<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\PositionDepositConfig;

class PositionDepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return PositionDepositConfig::class;
    }

}
