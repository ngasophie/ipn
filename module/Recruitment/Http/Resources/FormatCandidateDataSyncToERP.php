<?php

namespace Module\Recruitment\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Module\Recruitment\Services\UserDocumentService;

/** @mixin \Module\Recruitment\Models\Candidate */
class FormatCandidateDataSyncToERP extends JsonResource
{
    public function toArray(Request $request): array
    {
        $userDocuments = [];
        if ($this->user->documents->isNotEmpty()) {
            $userDocumentService = resolve(UserDocumentService::class);
            $userDocuments       = $userDocumentService->formatDocumentDataSyncToERP($this->user_id, $this->user->documents);
        }

        $profile = $this->user->profile ? UserProfileResource::make($this->user->profile)->resolve() : [];

        return [
            ...data_get($this->additional, 'input', $request->input()),
            'candidate' => [
                'id'                   => $this->id,
                'name'                 => $this->name,
                'district_register_id' => $this->district_register_id,
                'province_register_id' => $this->province_register_id,
                'source'               => $this->source,
                'channel'              => $this->channel,
                'status'               => $this->status,
                'gchat_channel_id'     => $this->gchat_channel_id,
                'master_profile_id'    => $this->master_profile_id,
                'apply_date'           => $this->apply_date,
                'created_at'           => $this->created_at,
            ],
            'profile' => [
                'phone' => $this->user->phone,
                ...$profile,
            ],
            'documents'      => $userDocuments['profile_document'] ?? [],
            'cic'            => $userDocuments['cic_document'] ?? [],
            'guardians'      => $this->user->guardian?->toArray() ?? [],
            'driver_license' => $this->user->driverLicense?->toArray() ?? [],
            'vehicle'        => $this->user->vehicleInfo?->only(['head_license_plate', 'tail_license_plate']) ?? [],
        ];
    }
}
