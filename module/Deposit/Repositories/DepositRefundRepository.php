<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\DepositRefund;

class DepositRefundRepository extends BaseRepository
{
    public function getModelClass()
    {
        return DepositRefund::class;
    }

    public function getByIds($ids)
    {
        return $this->_model->whereIn('id', $ids)->select('id')->get();
    }
}
