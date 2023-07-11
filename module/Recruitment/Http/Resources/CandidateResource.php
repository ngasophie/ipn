<?php

namespace Module\Recruitment\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Module\Recruitment\Services\Candidate\CandidateLogService;

/** @mixin \Module\Recruitment\Models\Candidate */
class CandidateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $logs = [];
        if (!empty($this->additional['logs'])) {
            $logs = $this->additional['logs'];
        } elseif ($this->relationLoaded('logs') && $this->logs->isNotEmpty()) {
            $candidateLogService = resolve(CandidateLogService::class);

            $logs = $candidateLogService->formatCandidateLogs($this->resource, $this->logs);
        }

        $appointments = [];
        if ($this->relationLoaded('appointments') && !empty($this->appointments->all())) {
            $appointments = $this->appointments->sortByDesc('id')->groupBy('type')->map(function ($row) {
                return $row->first();
            });
        }

        return [
            'id'            => $this->id,
            'user_id'       => $this->user_id,
            'name'          => $this->name,
            'job_id'        => $this->job_id,
            'job_province'  => [
                'id'   => $this->province_register_id,
                'name' => data_get($this->additional, 'province.name'),
            ],
            'job_district'  => [
                'id'   => $this->province_register_id,
                'name' => data_get($this->additional, 'district.name'),
            ],
            'job_source'    => $this->source,
            'job_channel'   => $this->channel,
            'status'        => $this->status,
            'reject_reason' => $this->reject_reason,

            'gchat_channel_id'  => $this->gchat_channel_id,
            'ekyc_id'           => $this->ekyc_id,
            'master_profile_id' => $this->master_profile_id,

            'apply_date' => $this->apply_date,
            'created_at' => $this->created_at,
            'created_by' => $this->created_by,

            'job'          => $this->relationLoaded('job') ? $this->job?->only(['id', 'name', 'short_desc']) : null,
            'appointments' => $appointments,
            'tags'         => $this->relationLoaded('tags') ? $this->tags->toArray() : [],
            'logs'         => $logs,
            'device_id'    => $this->user?->device_id,
        ];
    }
}
