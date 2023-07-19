<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\WorkTypeDepositConfig;

class WorkTypeDepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return WorkTypeDepositConfig::class;
    }

}
