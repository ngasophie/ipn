<?php

namespace Module\Recruitment\Repositories;

use Module\Recruitment\Models\UserDriverLicense;

class UserDriverLicenseRepository
{
    protected UserDriverLicense $userDriverLicense;

    public function __construct(UserDriverLicense $userDriverLicense)
    {
        $this->userDriverLicense = $userDriverLicense;
    }

    public function create($data)
    {
        $userDriverLicense = new $this->userDriverLicense;
        $userDriverLicense->fill($data);
        if ($userDriverLicense->save()) {
            return $userDriverLicense->fresh();
        }

        return false;
    }

    public function getByUserId($userId)
    {
        return $this->userDriverLicense->where('user_id', $userId)->first();
    }

    public function updateByModal(UserDriverLicense $userDriverLicense, $data)
    {
        $result = $userDriverLicense->update($data);

        if ($result) {
            return $userDriverLicense->fresh();
        }

        return null;
    }
}
