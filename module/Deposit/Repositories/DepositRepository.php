<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\Deposit;
use Module\Deposit\Models\DepositHistory;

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

    public function getCurrentDeposit($masterProfileId, $state)
    {
        return $this->_model->leftJoin('deposit_histories', function($q)
        {
            $q->on('deposit_histories.deposit_id', 'deposits.id')
                ->where('deposit_histories.status', DepositHistory::STATUS_ACCOUNTANT_CONFIRM);
        })
            ->where('deposits.master_profile_id', $masterProfileId)
            ->where('deposits.state', $state)
            ->select('deposits.id', 'master_profile_id', 'state', 'payment_money', 'receivables_at_work', 'deposits.status')
            ->selectRaw("SUM(CASE
               WHEN deposit_histories.type =" . DepositHistory::TYPE_PAY_DEPOSIT ." THEN deposited_money
               ELSE 0
               END) as total_deposited_money")
            ->selectRaw("SUM(
               CASE WHEN deposit_histories.type =" . DepositHistory::TYPE_REFUND_DEPOSIT ." THEN deposited_money
               ELSE 0
               END) as refund_money")
            ->groupBy('deposits.id')
            ->first();
    }

    public function updateByCondition($masterProfileId, $state, $dataUpdate)
    {
        return $this->_model->where('master_profile_id', $masterProfileId)
            ->where('state', $state)
            ->update($dataUpdate);
    }
}

