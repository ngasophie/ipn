<?php

namespace Module\Recruitment\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CandidateInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     *
     * @return array
     */
    public function toArray($request)
    {
        $moreInfo = json_decode($this->more_info, true);
        $result   = [
            'user_info' => [
                'name'                                   => $this->name,
                'card_id'                                => $this->userProfile->card_id ?? null,
                'place_issue_card_id'                    => $this->userProfile->place_issue_card_id ?? null,
                'date_issue_card_id'                     => $this->userProfile->date_issue_card_id ?? null,
                'birthday'                               => $this->userProfile->birthday ?? null,
                'gender'                                 => $this->userProfile->gender ?? null,
                'phone'                                  => $this->user->phone ?? null,
                'email'                                  => $this->userProfile->email ?? null,
                'resident_address'                       => [
                    'resident_address_province'     => $this->userProfile->resident_address_province ?? null,
                    'resident_address_district'     => $this->userProfile->resident_address_district ?? null,
                    'resident_address_sub_district' => $this->userProfile->resident_address_sub_district ?? null,
                    'resident_address_detail'       => $this->userProfile->resident_address_detail ?? null,
                ],
                'current_address' => [
                    'current_address_province'     => $this->userProfile->current_address_province ?? null,
                    'current_address_district'     => $this->userProfile->current_address_district ?? null,
                    'current_address_sub_district' => $this->userProfile->current_address_sub_district ?? null,
                    'current_address_detail'       => $this->userProfile->current_address_detail ?? null,
                ],
                'source'          => $this->source,
                'channel'         => $this->channel,
                'apply_date'      => $this->apply_date,
                'device_android'  => $this->device_android,
            ],
            'apply_info'      => [
                'job_id'                       => $this->job_id,
                'work_type'                    => $this->work_type,
                'work_shift'                   => $this->work_shift,
                'district_register_id'         => $this->district_register_id,
                'province_register_id'         => $this->province_register_id,
                'expected_join_time'           => $this->expected_join_time,
            ],
            'work_experience' => [
                'have_experience'       => $moreInfo['have_experience'] ?? null,
                'year_experience'       => $moreInfo['year_experience'] ?? null,
                'income_last_six_month' => [
                    'from' => $moreInfo['income_last_six_month']['from'] ?? null,
                    'to'   => $moreInfo['income_last_six_month']['to'] ?? null,
                ],
                'company'               => $moreInfo['company'] ?? [],
                'reason_leave'          => $moreInfo['reason_leave'] ?? [],
                'reasons_choosing_ghtk' => $moreInfo['reasons_choosing_ghtk'] ?? [],
                'desired_salary'        => [
                    'from' => $moreInfo['desired_salary']['from'] ?? null,
                    'to'   => $moreInfo['desired_salary']['to'] ?? null,
                ],
                'stick_with_ghtk'       => $moreInfo['stick_with_ghtk'] ?? null,
                'work_overtime'         => $moreInfo['work_overtime'] ?? null,
                'question'              => $moreInfo['question'] ?? null,
            ],
        ];

        return $result;
    }
}
