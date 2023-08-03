<?php

namespace App\Services\Cache;

class CacheService
{
    /**
     * @var \Illuminate\Cache\CacheManager
     */
    protected $cache;

    public function __construct()
    {
        $this->cache = resolve('cache');
    }

    public function flushCache(array $input): bool
    {
        if (!empty($input['tags'])) {
            $cache = $this->cache->tags(\Arr::wrap($input['tags']));

            if (!empty($input['keys'])) {
                return $cache->deleteMultiple(\Arr::wrap($input['keys']));
            } else {
                return $cache->flush();
            }
        } elseif (!empty($input['keys'])) {
            return $this->cache->deleteMultiple(\Arr::wrap($input['keys']));
        }

        return false;
    }

    /**
     * @param array|string $keys
     * @param null|array|string $tags
     * @return array
     */
    public function getCache(array|string $keys, array|string|null $tags = null): array
    {
        if (!empty($tags)) {
            $data = $this->cache->tags(\Arr::wrap($tags))->many(\Arr::wrap($keys));
        } else {
            $data = $this->cache->many(\Arr::wrap($keys));
        }

        return [
            'success' => !empty($data),
            'data'   => $data,
        ];
    }

    /**
     * @param string $key cache key
     * @param mixed $value cache value
     * @param null|string $ttl time to life of cache
     * @param null|array|string $tags cache tags
     *
     * @return bool|null
     * @see https://php.net/manual/en/dateinterval.createfromdatestring.php
     */
    public function setCache(string $key, $value, string|null $ttl = null, array|string|null $tags = null): ?bool
    {
        $ttl = !empty($ttl) ? \DateInterval::createFromDateString($ttl) : null;
        if (!empty($tags)) {
            return $this->cache->tags(\Arr::wrap($tags))->put($key, $value, $ttl);
        } else {
            return $this->cache->put($key, $value, $ttl);
        }
    }
}
