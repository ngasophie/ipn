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
        $department  = $this->extraInfo['departments']->where('id', $this->department_id)->first();
        $positions   = !empty($this->position_ids) ? $this->extraInfo['positions']->whereIn('id', array_filter(explode(',', $this->position_ids)))->sortBy('position_name')->pluck('position_name')->toArray() : [];
        $workTypes   = !empty($this->work_type_ids) ? $this->extraInfo['workTypes']->whereIn('id', array_filter(explode(',', $this->work_type_ids)))->sortBy('work_type_description')->pluck('work_type_description')->toArray() : [];
        $provinceIds = !empty($this->province_ids) ? $this->extraInfo['provinces']->whereIn('id', array_filter(explode(',', $this->province_ids)))->sortBy('name')->pluck('name')->toArray() : [];
        $stations    = !empty($this->station_ids) ? $this->extraInfo['stations']->whereIn('id', array_filter(explode(',', $this->station_ids)))->sortBy('name')->pluck('name')->toArray() : [];

        return [
            'id'                 => $this->id,
            'department'         => $department['name'] ?? '',
            'positions'          => implode(',', $positions),
            'work_types'         => implode(',', $workTypes),
            'provinces'          => implode(',', $provinceIds),
            'stations'           => implode(',', $stations),
            'region'             => RegionDepositConfig::REGION_NAME[$this->region] ?? '',
            'payment_money'      => $this->payment_money,
            'receivable_at_work' => $this->receivable_at_work,
            'from'               => $this->from,
            'to'                 => $this->to,
        ];
    }
}
