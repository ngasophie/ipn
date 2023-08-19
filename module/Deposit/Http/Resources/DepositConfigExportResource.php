<?php

namespace Module\Deposit\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Module\Deposit\Models\RegionDepositConfig;

class DepositConfigExportResource extends ResourceCollection
{
    private $extraInfo;

    /**
     * Create a new resource instance.
     *
     * @param mixed $resource
     * @param mixed $extraInfo
     *
     * @return void
     */
    public function __construct($resource, $extraInfo)
    {
        // Ensure you call the parent constructor
        parent::__construct($resource);
        $this->resource = $resource;

        $this->extraInfo = $extraInfo;
    }

    public function toArray(Request $request): array
    {
        $positions = $this->extraInfo['positions']->sortBy('position_name')->pluck('position_name')->toArray();
        $workTypes = $this->extraInfo['workTypes']->sortBy('work_type_description')->pluck('work_type_description')->toArray();
        $provinceIds = $this->extraInfo['provinces']->sortBy('name')->pluck('name')->toArray();
        $stations = $this->extraInfo['stations']->sortBy('name')->pluck('name')->toArray();

        return [
            'id' => $this->id,
            'department' => $this->extraInfo['departments']['name'] ?? '',
            'positions' => implode(',', $positions),
            'work_types' => implode(',', $workTypes),
            'provinces' => implode(',', $provinceIds),
            'stations' => implode(',', $stations),
            'region' => RegionDepositConfig::REGION_NAME[$this->region] ?? '',
            'payment_money' => $this->payment_money,
            'receivable_at_work' => $this->receivable_at_work,
            'from' => $this->from,
            'to' => $this->to
        ];
    }
}

