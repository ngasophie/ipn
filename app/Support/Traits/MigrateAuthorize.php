<?php

namespace App\Support\Traits;

use App\Contracts\HrmService;
use App\Exceptions\UnauthorizedException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

trait MigrateAuthorize
{
    /**
     * Determine if the entity has the given abilities.
     *
     * @param  iterable|string  $abilities
     * @param  array|mixed  $arguments
     *
     * @return bool
     */
    public function can($abilities, $arguments = [])
    {
        return $this->canPer($abilities, throwException: false);
    }

    /**
     * Determine if the entity has any of the given abilities.
     *
     * @param  iterable|string  $abilities
     * @param  array|mixed  $arguments
     *
     * @return bool
     */
    public function canAny($abilities, $arguments = [])
    {
        return $this->canAnyPer(\Arr::wrap($abilities));
    }

    /**
     * Determine if the entity has the given abilities.
     *
     * @param string $ability
     * @param string           $type
     * @param array           $params
     * @param bool           $throwException
     *
     * @throws \Throwable
     *
     * @return bool
     */
    public function canPer($ability, $type = '', $params = [], $throwException = true)
    {
        $cacheKey = "user_{$this->id}_has_$ability";
        $result   = Cache::tags(config('permission.cache.tag'))
            ->remember($cacheKey, config('permission.cache.ttl'), function () use ($ability) {
                $hrmService = resolve(HrmService::class);
                $response   = $hrmService->userCanPermission($this->id, $ability);
                Log::info('call hrm');

                if (empty($response)) {
                    return null;
                }

                return $response;
            });
        Log::info('k call hrm');


        if ($result['success']) {
            return true;
        }

        if (!$throwException) {
            return false;
        }
        Log::info(3);


        throw UnauthorizedException::forPermissions([$ability], $result['message'] ?? '');

    }

    /**
     * @throws \Throwable
     */
    public function canAnyPer(array $abilities, $type = '', $params = []): bool
    {
        foreach ($abilities as $ability) {
            if ($this->canPer($ability, $type, $params, false)) {
                return true;
            }
        }

        return false;
    }
}
