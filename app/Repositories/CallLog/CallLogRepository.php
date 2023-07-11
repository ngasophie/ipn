<?php

namespace App\Repositories\CallLog;

use App\Models\Erp\CallLog;

class CallLogRepository
{
    /**
     * @var CallLog
     */
    protected $callLog;

    /**
     * CallLog constructor.
     */
    public function __construct(CallLog $callLog)
    {
        $this->callLog = $callLog;
    }

    public function getCallLogsByTargetPhones(array $targetPhones, $timeStart = null, $timeEnd = null)
    {
        $query = $this->callLog->newQuery()
            ->select(['id', 'src', 'dst', 'calldate', 'total_duration', 'callstate', 'clid', 'answer_duration'])
            ->whereIn('dst', $targetPhones);

        if (!empty($timeStart)) {
            $query->whereDate('calldate', '>=', $timeStart);
        }
        if (!empty($timeEnd)) {
            $query->whereDate('calldate', '<=', $timeEnd);
        }

        return $query->get();
    }
}
