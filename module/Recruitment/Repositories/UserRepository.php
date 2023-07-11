<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Models\User;

class UserRepository extends BaseRepository
{
    public function getModelClass()
    {
        return User::class;
    }

    public function getUnique($deviceId, $phone): ?User
    {
        return $this->_model->select(['*'])
            ->where('device_id', $deviceId)
            ->where('phone', $phone)->first();
    }

    public function getUserCreatedByHR($phone)
    {
        return $this->_model->where('phone', $phone)
            ->where('device_id', User::DEVICE_ID_CREATED_BY_HR)
            ->where('created_by', '>', 0)->first();
    }

    public function saveUser($user)
    {
        $user->updated_by = Auth::id();
        if ($user->save()) {
            return true;
        }

        return false;
    }

    public function createUser($data)
    {
        $user = new $this->_model;
        $user->fill($data);
        if ($user->save()) {
            return $user;
        }

        return false;
    }

    public function getByPhone($phone)
    {
        return $this->_model->where('phone', $phone)->first();
    }
}
