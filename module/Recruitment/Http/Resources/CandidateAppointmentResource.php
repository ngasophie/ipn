<?php

namespace Module\Recruitment\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \Module\Recruitment\Models\CandidateAppointment */
class CandidateAppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'candidate_id' => $this->candidate_id,
            'type'         => $this->type,
            'station_id'   => $this->station_id,
            'datetime'     => $this->appointment_time,
            'created_by'   => $this->created_by,
            'created_at'   => $this->created_at,
            'updated_by'   => $this->updated_by,
            'updated_at'   => $this->updated_at,
        ];
    }
}
