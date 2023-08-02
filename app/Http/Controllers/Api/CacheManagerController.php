<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Cache\CacheService;
use Illuminate\Http\Request;

class CacheManagerController extends Controller
{
    /**
     * @var CacheService
     */
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    public function flushAllCache()
    {
        \Auth::user()->canPer('cache-manager.flush');

        try {
            $success = $this->cacheService->flushAllCache();
            if ($success) {
                return response_success([], 'Flush cache successfully');
            } else {
                return response_error(message: 'Flush cache failed');
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error();
        }
    }

    public function flushCacheTags(Request $request)
    {
        $request->validate([
            'tags'   => 'required|array',
            'tags.*' => 'alpha_dash',
        ]);

        \Auth::user()->canPer('cache-manager.flush');

        try {
            $success = $this->cacheService->flushCacheTags($request->input('tags'));
            if ($success) {
                return response_success([], 'Flush cache successfully');
            } else {
                return response_error(message: 'Flush cache failed');
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error();
        }
    }

    public function flushCacheKey(Request $request)
    {
        $request->validate([
            'key' => 'required|alpha_dash',
            'tag' => 'nullable|alpha_dash',
        ]);

        \Auth::user()->canPer('cache-manager.flush');

        try {
            $success = $this->cacheService->flushCacheKey($request->only(['tag', 'key']));
            if ($success) {
                return response_success([], 'Flush cache successfully');
            } else {
                return response_error(message: 'Flush cache failed');
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error();
        }
    }
}
