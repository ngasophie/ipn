<?php

namespace Module\Recruitment\Services;

use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Repositories\VehicleInformationRepository;

class VehicleInformationService
{
    protected $vehicleInformationRepository;

    public function __construct(
        VehicleInformationRepository $vehicleInformationRepository
    ) {
        $this->vehicleInformationRepository = $vehicleInformationRepository;
    }

    /**
     * @return true[]
     */
    public function updateOrCreateVehicleInfo($data, $userId, $uploadBy)
    {
        $authUserId    = Auth::id();
        $existVehicle  = $this->vehicleInformationRepository->getByUserId($authUserId);
        // Lưu thông tin người bảo lãnh
        $dataUpdate = [
            'head_license_plate'     => strtoupper($data['head_license_plate']),
            'tail_license_plate'     => strtoupper($data['tail_license_plate']),
            'user_id'                => $userId,
        ];

        if ($existVehicle) {
            $dataUpdate['updated_by'] = $uploadBy;
            $this->vehicleInformationRepository->updateByModal($existVehicle, $dataUpdate);
        } else {
            $dataUpdate['created_by'] = $uploadBy;
            $this->vehicleInformationRepository->create($dataUpdate);
        }

        return [
            'success' => true,
        ];
    }
}
