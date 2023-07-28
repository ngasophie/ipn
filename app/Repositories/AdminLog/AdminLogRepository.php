<?php

namespace App\Repositories\AdminLog;

use App\Models\Erp\AdminLog;

class AdminLogRepository
{
    /**
     * @var AdminLog
     */
    protected $adminLog;

    /**
     * StaffLog constructor.
     *
     * @throws \Exception
     */
    public function __construct(AdminLog $adminLog)
    {
        $this->adminLog = $adminLog;
    }

    public function getModel(): AdminLog
    {
        return $this->adminLog;
    }

    public function getLogRolePermission($data)
    {
        $results = $this->adminLog
            ->select(['data_before', 'data_after'])
            ->where('action', $data['action'])
            ->where('table', $data['table'])
            ->where('in_month', $data['month'])
            ->where('in_year', $data['year']);

        if (!empty($data['fromable_id'])) {
            $results = $results->where('fromable_id', $data['fromable_id']);
        }

        if (!empty($data['fromable_type'])) {
            $results = $results->where('fromable_type', $data['fromable_type']);
        }

        return $results->orderBy('id', 'desc')
                ->paginate($data['per_page'], ['*'], 'page', $data['current_page']);
    }
}
