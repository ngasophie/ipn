<?php

namespace Module\Recruitment\Services;

use Module\Recruitment\Repositories\UserGuardianRepository;

class UserGuardianService
{
    protected $userGuardianRepository;

    public function __construct(
        UserGuardianRepository $userGuardianRepository
    ) {
        $this->userGuardianRepository = $userGuardianRepository;
    }

    /**
     * @return true[]
     */
    public function updateOrCreateGuardian($data, $userId, $updatedBy)
    {
        $existGuardian = $this->userGuardianRepository->getByUserId($userId);

        // Lưu thông tin người bảo lãnh
        $dataUpdateGuardian = [
            'birthday'                      => $data['guardian_birthday'],
            'current_address_detail'        => $data['guardian_current_address_detail'],
            'current_address_district'      => $data['guardian_current_address_district'],
            'current_address_province'      => $data['guardian_current_address_province'],
            'current_address_sub_district'  => $data['guardian_current_address_sub_district'],
            'fullname'                      => $data['guardian_name'],
            'personal_id'                   => $data['guardian_id_card'],
            'phone'                         => $data['guardian_phone'],
            'relation'                      => $data['guardian_relation'],
            'resident_address_district'     => $data['guardian_resident_address_district'],
            'resident_address_province'     => $data['guardian_resident_address_province'],
            'resident_address_sub_district' => $data['guardian_resident_address_sub_district'],
            'authentic_place'               => $data['guardian_authentic_place'],
            'grant_place'                   => $data['guardian_place_grant'],
            'grant_date'                    => $data['guardian_issue_date'],
            'user_id'                       => $userId,
        ];

        if ($existGuardian) {
            $dataUpdateGuardian['updated_by'] = $updatedBy;
            $this->userGuardianRepository->updateByModal($existGuardian, $dataUpdateGuardian);
        } else {
            $dataUpdateGuardian['created_by'] = $updatedBy;
            $this->userGuardianRepository->create($dataUpdateGuardian);
        }

        return [
            'success' => true,
        ];
    }
}
