<?php

namespace Module\Recruitment\Repositories;

use Module\Recruitment\Models\VehicleInformation;

class VehicleInformationRepository
{
    protected $vehicleInformation;

    public function __construct(
        VehicleInformation $vehicleInformation
    ) {
        $this->vehicleInformation = $vehicleInformation;
    }

    public function getByUserId($userId)
    {
        return $this->vehicleInformation->where('user_id', $userId)->first();
    }

    public function updateByModal(VehicleInformation $vehicleInformation, $data)
    {
        $result = $vehicleInformation->update($data);

        if ($result) {
            return $vehicleInformation->fresh();
        }

        return null;
    }

    public function create($data)
    {
        $vehicleInformation = new $this->vehicleInformation;
        $vehicleInformation->fill($data);
        if ($vehicleInformation->save()) {
            return $vehicleInformation->fresh();
        }

        return false;
    }
}
