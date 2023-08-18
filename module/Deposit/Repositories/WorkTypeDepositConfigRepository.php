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

    public function deleteByDeposit($depositId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->delete();
    }

    public function getByDepositId($depositId, $positionDepositId, $workTypeId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->where('position_deposit_config_id', $positionDepositId)
            ->where('work_type_id', $workTypeId)
            ->first();
    }
}
