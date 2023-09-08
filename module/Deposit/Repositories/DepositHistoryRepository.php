<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\DepositHistory;

class DepositHistoryRepository extends BaseRepository
{
    public function getModelClass()
    {
        return DepositHistory::class;
    }

    public function getByIds($ids)
    {
        return $this->_model->whereIn('id', $ids)->select('id')->get();
    }
}
