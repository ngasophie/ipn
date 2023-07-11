<?php

namespace App\Services\Cache;

class CacheService
{
    /**
     * @var \Illuminate\Cache\CacheManager|\Illuminate\Cache\TaggedCache
     */
    protected $cache;

    public function __construct()
    {
        $this->cache = resolve('cache');
    }

    public function flushAllCache(): bool
    {
        return $this->cache->flush();
    }

    public function flushCacheTags(array $tags): bool
    {
        return $this->cache->tags($tags)->flush();
    }

    public function flushCacheKey($input): bool
    {
        if (!empty($input['tags'])) {
            return $this->cache->tags($input['tag'])->forget($input['key']);
        }

        return $this->cache->forget($input['key']);
    }
}
