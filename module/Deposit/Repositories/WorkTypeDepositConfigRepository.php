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

    public function deleteByDepositAndWt($depositId, $workTypeIds)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->whereIn('work_type_id', $workTypeIds)
            ->delete();
    }
}
