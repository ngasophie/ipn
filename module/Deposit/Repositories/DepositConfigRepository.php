<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\DepositConfig;

class DepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return DepositConfig::class;
    }

}
