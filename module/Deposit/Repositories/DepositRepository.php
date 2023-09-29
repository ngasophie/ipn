<?php

namespace Module\Deposit\Repositories;

use App\Models\Erp\ErpUserWorkType;
use App\Repositories\Base\BaseRepository;
use Module\Common\Models\UserWorkType;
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

    public function getDepositByConditions($conditions)
    {
        $query = $this->_model->join('users', 'users.master_profile_id', 'deposits.master_profile_id')
            ->join('master_profiles', 'master_profiles.id', 'users.master_profile_id')
            ->join('stations', 'users.station_id', 'stations.id')
            ->where('virtual_user', 0)
            ->where('deposits.state', Deposit::NEW_STATE);
        if (!empty($conditions['stations'])) {
            $query = $query->whereIn('users.station_id', $conditions['stations']);
        }
        if (!empty($conditions['staff_code'])) {
            $query = $query->where('master_profiles.staff_code', $conditions['staff_code']);
        }
        if (!empty($conditions['region'])) {
            $query = $query->where('master_profiles.region', $conditions['region']);
        }
        if (!empty($conditions['province_id'])) {
            $query = $query->where('stations.province_id', $conditions['province_id']);
        }
        if (!empty($conditions['station_id'])) {
            $query = $query->where('stations.id', $conditions['province_id']);
        }
        if (!empty($conditions['department_id'])) {
            $query = $query->where('emp_positions.department_id', $conditions['department_id']);
        }
        if (!empty($conditions['position_job'])) {
            $query = $query->leftjoin('emp_profiles', 'emp_profiles.user_id', 'users.id')
                ->leftjoin('emp_positions', 'emp_positions.id', 'emp_profiles.position_job')
                ->where('emp_positions.id', $conditions['position_job']);
        }
        if (!empty($conditions['join_date'])) {
            $query = $query->where('master_profiles.join_date', '>=', $conditions['join_date']);
        }
        if (!empty($conditions['work_type_id'])) {
            $query = $query->leftjoin('deposit_histories.status', function($join) {
                $join->on('users_work_types.user_id', 'users.id')
                    ->whereIn('users_work_types.status', [ErpUserWorkType::STATUS_ACTIVE, ErpUserWorkType::STATUS_PENDING]);
            })
            ->where('users_work_types.work_type_id', $conditions['work_type_id']);
        }
        if (!empty($conditions['from'])) {
            $query = $query->where('deposits.created', '>=', $conditions['from']);
        }
        if (!empty($conditions['to'])) {
            $query = $query->where('deposits.created', '<=', $conditions['to']);
        }

        if (!empty($conditions['deposited_id'])) {
            $query = $query->whereNotIn('deposits.id', $conditions['deposited_id']);
        }

        if (!empty($conditions['status'])) {
            $query = $query->whereNotIn('deposits.status', $conditions['status']);
        }

        if (!empty($conditions['approved'])) {
            $query = $query->lefjoin('deposit_histories', function($join) {
                $join->on('deposit_histories.deposit_id', 'deposits.id')
                    ->where('deposit_histories.status', '<>', DepositHistory::PAYMENT_METHOD_CLEARING_REFUND);
            })->where('deposit_histories.status', $conditions['approved']);
        }

            return $query->orderBy('id', 'desc')->distinct()->select('deposits.id')->paginate($conditions['limit'])
                ->appends($conditions);
    }

    public function getInfoDeposits($ids)
    {
        return $this->_model->join('users', 'users.master_profile_id', 'deposits.master_profile_id')
            ->join('master_profiles', 'master_profiles.id', 'users.master_profile_id')
            ->whereIn('deposits.id', $ids)
            ->where('deposits.state', Deposit::NEW_STATE)
            ->
    }
}
