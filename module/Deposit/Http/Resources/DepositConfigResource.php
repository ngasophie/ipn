<?php

namespace Module\Deposit\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DepositConfigResource extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        $data = [];
        foreach ($this->collection as $depositConfig) {
            $data[] = [
                'id' => $depositConfig->id,
                'department_id' => $depositConfig->department_id,
                'payment_money' => $depositConfig->payment_money,
                'receivable_at_work' => $depositConfig->receivable_at_work,
                'from' => $depositConfig->from,
                'region' => $depositConfig->region,
                'position_ids' => $depositConfig->position_ids ? array_unique(array_filter(explode(',', $depositConfig->position_ids))) : [],
                'work_type_ids' => $depositConfig->work_type_ids ? array_unique(array_filter(explode(',', $depositConfig->work_type_ids))) : [],
                'province_ids' => $depositConfig->province_ids ? array_unique(array_filter(explode(',', $depositConfig->province_ids))) : [],
                'station_ids' => $depositConfig->station_ids ? array_unique(array_filter(explode(',', $depositConfig->station_ids))) : [],
                'to' => $depositConfig->to,
                'created' => $depositConfig->created,
                'created_by' => $depositConfig->created_by,
                'modified' => $depositConfig->modified,
                'modified_by' => $depositConfig->modified_by,

            ];
        }

        return array_values($data);
    }
}

