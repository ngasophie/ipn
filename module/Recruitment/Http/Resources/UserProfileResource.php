<?php

namespace Module\Recruitment\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Module\Recruitment\Supports\Enums\CandidateDegree;

/** @mixin \Module\Recruitment\Models\UserProfile */
class UserProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                            => $this->id,
            'user_id'                       => $this->user_id,
            'gender'                        => $this->gender,
            'birthday'                      => $this->birthday,
            'email'                         => $this->email,
            'avatar'                        => get_full_url($this->avatar),
            'marital_status'                => $this->marital_status,
            'ethnic'                        => $this->ethnic,
            'nationality'                   => $this->nationality,
            'degree'                        => CandidateDegree::from($this->degree)->label(),
            'native_country_province'       => $this->native_country_province,
            'native_country_district'       => $this->native_country_district,
            'native_country_sub_district'   => $this->native_country_sub_district,
            'resident_address_province'     => $this->resident_address_province,
            'resident_address_district'     => $this->resident_address_district,
            'resident_address_sub_district' => $this->resident_address_sub_district,
            'resident_address_detail'       => $this->resident_address_detail,
            'current_address_province'      => $this->current_address_province,
            'current_address_district'      => $this->current_address_district,
            'current_address_sub_district'  => $this->current_address_sub_district,
            'current_address_detail'        => $this->current_address_detail,
            'created_by'                    => $this->created_by,
            'updated_by'                    => $this->updated_by,
            'created_at'                    => $this->created_at,
            'updated_at'                    => $this->updated_at,
        ];
    }
}
