<?php

namespace Module\Deposit\Services;
use App\Services\HRM\HrmService;

class DepositHrmService
{
    public function updateDataDepositHrmJob($data)
    {
        $hrmService = resolve(HrmService::class);
        $hrmService->interactWithHrm(HrmService::HRM_API['update-deposit-by-rule'], $data);
    }

    public function updateStatusOnBoard($data)
    {
        $hrmService = resolve(HrmService::class);
        $hrmService->interactWithHrm(HrmService::HRM_API['update-status-on-board'], $data);
    }
}
