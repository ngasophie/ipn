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

    public function deleteByDeposit($depositId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->delete();
    }

    public function getByDepositId($depositId, $positionId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->where('position_id', $positionId)
            ->first();
    }

}
