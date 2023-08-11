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

    public function getByDepositId($depositId, $provinceConfigId,  $stationId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->where('station_id', $stationId)
            ->where('province_deposit_config_id', $provinceConfigId)
            ->first();
    }
}
