<?php

namespace Module\Recruitment\Repositories;

use App\Support\Traits\BasicFetchQueriesTrait;
use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Models\UserProfile;
use Module\Recruitment\Supports\Enums\EkycStatus;

class UserProfileRepository
{
    use BasicFetchQueriesTrait;
    protected UserProfile $userProfile;

    public function __construct(UserProfile $userProfile)
    {
        $this->userProfile = $userProfile;
        $this->model       = &$this->userProfile;
    }

    public function create($data)
    {
        return $this->userProfile->create($data);
    }

    public function update($data, $id)
    {
        $model = $this->userProfile->find($id);
        if (!$model) {
            return false;
        }
        $model->fill($data);

        return $model->save();
    }

    public function findByUserId($userId, $columns = ['*'])
    {
        return $this->userProfile->select($columns)->where('user_id', $userId)->first();
    }

    public function createOrUpdate($dataUpdate, $userId, $updatedBy = 0)
    {
        $profile = $this->findByUserId($userId);
        if ($profile) { // update
            $dataUpdate['updated_by'] = $updatedBy;

            return $this->update($dataUpdate, $profile->id);
        }
        // create
        $dataUpdate['user_id']    = $userId;
        $dataUpdate['created_by'] = $updatedBy;

        return $this->create($dataUpdate);
    }

    public function findActiveEkycId($ekycId)
    {
        return $this->userProfile->select(['user_id', 'ekyc_status'])
            ->where('ekyc_id', $ekycId)
            ->whereIn('ekyc_status', [EkycStatus::CONFIRM_PENDING->value, EkycStatus::CONFIRM_MATCHED->value])
            ->first();
    }

    public function updateUserProfile($userProfile)
    {
        $userProfile->updated_by = Auth::id();
        if ($userProfile->save()) {
            return true;
        }

        return false;
    }

    public function createUserProfile($data)
    {
        $userProfile             = new $this->userProfile;
        $userProfile             = $userProfile->fill($data);
        if ($userProfile->save()) {
            return $userProfile;
        }

        return false;
    }

    public function findByCardId($cardId)
    {
        return $this->userProfile->where('card_id', $cardId)->first();
    }
}
