<?php

namespace App\Support\Traits;

use App\Contracts\HrmService;
use App\Exceptions\UnauthorizedException;
use Illuminate\Support\Facades\Cache;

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
        $result   = Cache::tags(config('permission.cache.key'))
            ->remember($cacheKey, config('permission.cache.ttl'), function () use ($ability) {
                $hrmService = resolve(HrmService::class);
                $response   = $hrmService->userCanPermission($this->id, $ability);

                if (empty($response)) {
                    return null;
                }

                return $response->json();
            });

        if ($result['success']) {
            return true;
        }

        if (!$throwException) {
            return false;
        }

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
