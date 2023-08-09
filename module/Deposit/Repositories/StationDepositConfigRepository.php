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

    public function deleteByDepositAndStation($depositId, $stationIds)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->whereIn('station_id', $stationIds)
            ->delete();
    }
}
