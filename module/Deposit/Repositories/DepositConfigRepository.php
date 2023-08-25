<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Facades\DB;
use Module\Deposit\Models\DepositConfig;

class DepositConfigRepository extends BaseRepository
{
    public function getModelClass()
    {
        return DepositConfig::class;
    }

    public function getConfigByCondition($conditions)
    {
        $query = $this->_model->where('deposit_configs.is_deleted', 0);
        if (!empty($conditions['payment_money'])) {
            $query = $query->where('payment_money', $conditions['payment_money']);
        }
        if (!empty($conditions['receivable_at_work'])) {
            $query = $query->where('receivable_at_work', $conditions['receivable_at_work']);
        }
        if (!empty($conditions['from'])) {
            $query = $query->where('from', $conditions['from']);
        }
        if (!empty($conditions['to'])) {
            $query = $query->where('to', $conditions['to']);
        }
        if (!empty($conditions['region'])) {
            $query = $query->join('region_deposit_configs', 'region_deposit_configs.deposit_config_id', 'deposit_configs.id')
                ->where('region', $conditions['region']);
        }
        if (!empty($conditions['province_ids'])) {
            $query = $query->join('province_deposit_configs', 'province_deposit_configs.deposit_config_id', 'deposit_configs.id')
                ->whereIn('province_id', $conditions['province_ids']);
        }
        if (!empty($conditions['station_ids'])) {
            $query = $query->join('station_deposit_configs', 'station_deposit_configs.deposit_config_id', 'deposit_configs.id')
                ->whereIn('station_id', $conditions['station_ids']);
        }
        if (!empty($conditions['department_id'])) {
            $query = $query->where('department_id', $conditions['department_id']);
        }
        if (!empty($conditions['position_ids'])) {
            $query = $query->join('position_deposit_configs', 'position_deposit_configs.deposit_config_id', 'deposit_configs.id')
                ->whereIn('position_id', $conditions['position_ids']);
        }
        if (!empty($conditions['work_type_ids'])) {
            $query = $query->join('work_type_deposit_configs', 'work_type_deposit_configs.position_deposit_config_id', 'position_deposit_configs.id')
                ->whereIn('work_type_id', $conditions['work_type_ids']);
        }

        return $query->distinct()->select('deposit_configs.id')->paginate($conditions['limit'])
            ->appends($conditions);
    }

    public function getConfigByIds($depositConfigIds)
    {
        return $this->_model->leftJoin('position_deposit_configs', 'position_deposit_configs.deposit_config_id', 'deposit_configs.id')
            ->leftJoin('work_type_deposit_configs', 'work_type_deposit_configs.position_deposit_config_id', 'position_deposit_configs.id')
            ->leftJoin('region_deposit_configs', 'region_deposit_configs.deposit_config_id', 'deposit_configs.id')
            ->leftJoin('province_deposit_configs', 'province_deposit_configs.deposit_config_id', 'deposit_configs.id')
            ->leftJoin('station_deposit_configs', 'station_deposit_configs.deposit_config_id', 'deposit_configs.id')
            ->where('deposit_configs.is_deleted', 0)
            ->whereIn('deposit_configs.id', $depositConfigIds)
            ->select(['deposit_configs.id', 'deposit_configs.created', 'deposit_configs.created_by', 'deposit_configs.department_id', 'deposit_configs.from',
                'deposit_configs.to', 'deposit_configs.modified', 'deposit_configs.modified_by', 'deposit_configs.payment_money', 'deposit_configs.receivable_at_work',
                'region_deposit_configs.region',
                DB::raw('group_concat(distinct work_type_deposit_configs.work_type_id) as work_type_ids'),
                DB::raw('group_concat(distinct position_deposit_configs.position_id) as position_ids'),
                DB::raw('group_concat(distinct province_deposit_configs.province_id) as province_ids'),
                DB::raw('group_concat(distinct station_deposit_configs.station_id) as station_ids')])
            ->groupBy('deposit_configs.id')->get();
    }

    public function getAll()
    {
        return $this->_model->leftJoin('position_deposit_configs', 'position_deposit_configs.deposit_config_id', 'deposit_configs.id')
            ->leftJoin('work_type_deposit_configs', 'work_type_deposit_configs.position_deposit_config_id', 'position_deposit_configs.id')
            ->leftJoin('region_deposit_configs', 'region_deposit_configs.deposit_config_id', 'deposit_configs.id')
            ->leftJoin('province_deposit_configs', 'province_deposit_configs.deposit_config_id', 'deposit_configs.id')
            ->leftJoin('station_deposit_configs', 'station_deposit_configs.deposit_config_id', 'deposit_configs.id')
            ->where('deposit_configs.is_deleted', 0)
            ->select(['deposit_configs.id', 'deposit_configs.created', 'deposit_configs.created_by', 'deposit_configs.department_id', 'deposit_configs.from',
                'deposit_configs.to', 'deposit_configs.modified', 'deposit_configs.modified_by', 'deposit_configs.payment_money', 'deposit_configs.receivable_at_work',
                'region_deposit_configs.region',
                DB::raw('group_concat(distinct work_type_deposit_configs.work_type_id) as work_type_ids'),
                DB::raw('group_concat(distinct position_deposit_configs.position_id) as position_ids'),
                DB::raw('group_concat(distinct province_deposit_configs.province_id) as province_ids'),
                DB::raw('group_concat(distinct station_deposit_configs.station_id) as station_ids')])
            ->groupBy('deposit_configs.id')->get();
    }

    public function getById($id)
    {
        return $this->_model->where('id', $id)->first();
    }
}
