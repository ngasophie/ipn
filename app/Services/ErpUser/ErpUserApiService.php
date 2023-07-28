<?php

namespace App\Services\ErpUser;

use App\Models\Erp\ErpUser;
use App\Services\HRM\HrmService;
use App\Support\GraphqlQueries\UserQueries;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ErpUserApiService
{
    /**
     * @throws ModelNotFoundException<ErpUser>
     *
     * @return null|ErpUser
     */
    public function findOneErpUserById(int $id, array $columns = ['*'])
    {
    }

    /**
     * @return Collection<ErpUser>
     */
    public function getErpUserByIds(array $ids, array $columns = ['*'])
    {
    }

    /**
     * Lấy thông cơ bản của user: id, username, fullname, group, position, status, số phone.
     *
     * @return void
     */
    public function getUserBasicInfo()
    {
    }

    public function getUserInfoById($userId)
    {
        $hrmService = resolve(HrmService::class);
        $userQuery  = UserQueries::queryGetUserById([
            'id' => $userId,
        ]);
        $userInfo = $hrmService->graphQl($userQuery);
        if (empty($userInfo['data']['User'])) {
            return null;
        }

        return $userInfo['data']['User'];
    }
}
