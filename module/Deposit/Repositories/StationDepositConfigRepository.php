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

    public function deleteByDeposit($depositId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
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
