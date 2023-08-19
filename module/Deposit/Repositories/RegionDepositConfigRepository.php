<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\RegionDepositConfig;

class RegionDepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return RegionDepositConfig::class;
    }

    public function deleteByDeposit($depositId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->delete();
    }

    public function getByDepositId($depositId, $region)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->where('region', $region)
            ->first();
    }
}
