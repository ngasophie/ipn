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

    public function deleteByDepositAndProvince($depositId, $provinceIds)
    {
        return $this->_model->where('deposit_config_id', $depositId)
            ->whereIn('province_id', $provinceIds)
            ->delete();
    }
}
