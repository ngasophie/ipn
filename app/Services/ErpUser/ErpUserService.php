<?php

namespace App\Services\ErpUser;

use App\Models\Erp\ErpUser;
use App\Repositories\ErpUser\ErpUserRepository;
use App\Services\HRM\HrmService;
use App\Support\GraphqlQueries\UserQueries;
use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ErpUserService implements \App\Contracts\ErpUserService
{
    public const ERP_USER_CACHE_TAG = 'erp_users';
    public const ERP_USER_CACHE_KEY = 'user#';
    public const ERP_USER_CACHE_TTL = '1 hours';

    private function createErpUserInstance(array $data = []): ErpUser
    {
        $userInstance = resolve(ErpUser::class);

        $userInstance->exists = true;

        foreach ($data as $key => $value) {
            $userInstance->setAttribute($key, $value);
        }

        return $userInstance;
    }

    /**
     * @throws ModelNotFoundException<ErpUser>
     *
     * @return null|ErpUser
     */
    public function findOneById(int $id, array $columns = ['*'], bool $throw = false)
    {
        $cacheKey  = static::ERP_USER_CACHE_KEY.$id;
        $cache_ttl = CarbonInterval::fromString(static::ERP_USER_CACHE_TTL);

        $user = \Cache::tags(static::ERP_USER_CACHE_TAG)->remember($cacheKey, $cache_ttl, function () use ($id) {
            $response = HrmService::graphQl(UserQueries::queryGetUserById(['id' => $id]));
            $userInfo = $response?->json('data.User');

            return !empty($userInfo) ? $this->createErpUserInstance($userInfo) : null;
        });

        if (empty($user) && $throw) {
            throw (new ModelNotFoundException())->setModel(ErpUser::class, $id);
        }

        return $user;
    }

    /**
     * @return Collection<ErpUser>
     */
    public function getErpUserByIds(array $ids, array $columns = ['*'])
    {
        $userCollection = $this->createErpUserInstance()->newCollection();

        foreach ($ids as $idx => $userId) {
            $cacheKey      = static::ERP_USER_CACHE_KEY . "_$userId";
            $userFromCache = \Cache::get($cacheKey);

            if (!empty($userFromCache)) {
                $userCollection->put($userFromCache['id'], $userFromCache);
                unset($ids[$idx]);
            }
        }

        if (!empty($ids)) {
            $cache_ttl = CarbonInterval::fromString(static::ERP_USER_CACHE_TTL);
            $cacheTag  = \Cache::tags(static::ERP_USER_CACHE_TAG);

            $response  = HrmService::graphQl(UserQueries::getUserListing(['ids' => $ids]));
            $userList  = $response?->json('data.UserListing.data');

            if (!empty($userList)) {
                foreach ($userList as $user) {
                    $user = $this->createErpUserInstance($user);
                    $userCollection->put($user->id, $user);

                    $cacheTag->set(static::ERP_USER_CACHE_KEY.$user->id, $user, $cache_ttl);
                }
            }
        }

        return $userCollection;
    }

    public function getUserInfoByUsername(string $username): ?ErpUser
    {
        $cacheKey  = static::ERP_USER_CACHE_KEY.$username;
        $cache_ttl = CarbonInterval::fromString(static::ERP_USER_CACHE_TTL);

        return \Cache::tags(static::ERP_USER_CACHE_TAG)->remember($cacheKey, $cache_ttl, function () use ($username) {
            $response = HrmService::graphQl(UserQueries::queryGetUserByUsername(['username' => $username]));
            $userInfo = $response['data']['User'];

            return !empty($userInfo) ? $this->createErpUserInstance($userInfo) : null;
        });
    }

    public function handleDataUser($data)
    {
        $dateTime = config('config.datetime_format');
        $userRepo = resolve(ErpUserRepository::class);
        if (empty($data['after'])) {
            $userRepo->delete($data['before']['id']);

            return true;
        }
        if (empty($data['before'])) {
            $exist = $userRepo->find($data['after']['id']);
            if (!$exist) {
                $userRepo->create($data['after']);
            }

            return true;
        }
        $data['after']['birthday'] = is_int($data['after']['birthday']) ? date($dateTime, $data['after']['birthday'] / 1000) : $data['after']['birthday'];
        $data['after']['last_changed_pw'] = is_int($data['after']['last_changed_pw']) ?  date($dateTime, $data['after']['last_changed_pw']/ 1000) : $data['after']['last_changed_pw'];
        $data['after']['created'] = is_int($data['after']['created']) ?  date($dateTime, $data['after']['created']/ 1000) : $data['after']['created'];
        $data['after']['modified'] = is_int($data['after']['modified']) ?  date($dateTime, $data['after']['modified']/ 1000) : $data['after']['modified'];

        $userRepo->update($data['after']['id'], $data['after']);

        return true;
    }
}
