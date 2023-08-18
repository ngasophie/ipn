<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\ProvinceDepositConfig;

class ProvinceDepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return ProvinceDepositConfig::class;
    }

    public function deleteByDeposit($depositId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->delete();
    }

    public function getByDepositId($depositId, $regionConfigId, $provinceId)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->where('region_deposit_config_id', $regionConfigId)
            ->where('province_id', $provinceId)
            ->first();
    }
}
