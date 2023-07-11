<?php

namespace Module\Recruitment\Repositories;

use Module\Recruitment\Models\UserGuardian;

class UserGuardianRepository
{
    protected $userGuardian;

    public function __construct(UserGuardian $userGuardian)
    {
        $this->userGuardian = $userGuardian;
    }

    public function create($data)
    {
        $userDocument = new $this->userGuardian;
        $userDocument->fill($data);
        if ($userDocument->save()) {
            return $userDocument->fresh();
        }

        return false;
    }

    public function getByUserId($userId)
    {
        return $this->userGuardian->where('user_id', $userId)->first();
    }

    public function updateByModal(UserGuardian $userGuardian, $data)
    {
        $result = $userGuardian->update($data);

        if ($result) {
            return $userGuardian->fresh();
        }

        return null;
    }
}
