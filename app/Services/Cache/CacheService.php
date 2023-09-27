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

    public function getCache(array|string $keys, array|string $tags = null): array
    {
        if (!empty($tags)) {
            $data = $this->cache->tags(\Arr::wrap($tags))->many(\Arr::wrap($keys));
        } else {
            $data = $this->cache->many(\Arr::wrap($keys));
        }

        return [
            'success' => !empty($data),
            'data'    => $data,
        ];
    }

    /**
     * @param string $key cache key
     * @param mixed $value cache value
     * @param null|int $ttl time to life of cache (second)
     * @param null|array|string $tags cache tags
     *
     * @see https://php.net/manual/en/dateinterval.createfromdatestring.php
     */
    public function setCache(string $key, $value, int $ttl = null, array|string $tags = null): ?bool
    {
        if (!empty($tags)) {
            return $this->cache->tags(\Arr::wrap($tags))->put($key, $value, $ttl);
        } else {
            return $this->cache->put($key, $value, $ttl);
        }
    }
}
