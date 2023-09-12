<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\Deposit;

class DepositRepository extends BaseRepository
{
    public function getModelClass()
    {
        return Deposit::class;
    }

    public function getByIds($ids)
    {
        return $this->_model->whereIn('id', $ids)->select('id')->get();
    }
}
