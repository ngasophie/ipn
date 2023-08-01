<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\DepositHistoryInfo;

class DepositHistoryInfoRepository extends BaseRepository
{
    public function getModelClass()
    {
        return DepositHistoryInfo::class;
    }

    public function getByRefBankId($refBankId)
    {
        return $this->_model->where('ref_bank_id', $refBankId)->first();
    }
}
