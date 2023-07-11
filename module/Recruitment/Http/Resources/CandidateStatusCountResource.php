<?php

namespace Module\Recruitment\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Supports\Enums\CandidateStatus;

/** @mixin Collection<Candidate> */
class CandidateStatusCountResource extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        $statuses =  [
            CandidateStatus::CONTACT->value,
            CandidateStatus::INTERVIEW->value,
            CandidateStatus::EXPECT_JOIN->value,
            CandidateStatus::REJECTED->value,
        ];

        $countByStatuses = $this->collection->toArray();
        $result          = [
            [
                'name'  => 'all',
                'label' => __('common.all'),
                'count' => $this->sum(),
            ],
        ];
        foreach ($statuses as $status) {
            $result[] = [
                'name'  => $status,
                'label' => CandidateStatus::from($status)->label(),
                'count' => $countByStatuses[$status] ?? 0,
            ];
        }

        return $result;
    }
}
