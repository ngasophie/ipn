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

    public function deleteByDepositAndPositions($depositId, $positionIds)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->whereIn('position_id', $positionIds)
            ->delete();
    }

    public function getByDepositId($depositId, $positionId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->where('position_id', $positionId)
            ->first();
    }

}
