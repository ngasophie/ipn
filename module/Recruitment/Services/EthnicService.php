<?php

namespace Module\Recruitment\Services;

use App\Contracts\HrmService;
use Illuminate\Support\Facades\Cache;

class EthnicService
{
    private const CACHE_LIST_ETHNIC_KEY      = 'ADDRESS_LIST_ETHNICS';
    private const CACHE_LIST_NATIONALITY_KEY = 'ADDRESS_LIST_NATIONALITY';

    public function getListEthnic()
    {
        $cacheKey    = self::CACHE_LIST_ETHNIC_KEY;

        return Cache::remember($cacheKey, now()->addDays(7), function () {
            $hrmService  = resolve(HrmService::class);
            $result      = $hrmService->getListEthnic();

            return $result['data'] ?? null;
        }) ?? [];
    }

    public function getListNationality()
    {
        $cacheKey        = self::CACHE_LIST_NATIONALITY_KEY;

        return Cache::remember($cacheKey, now()->addDays(7), function () {
            $hrmService  = resolve(HrmService::class);
            $result      = $hrmService->getListNationality();

            return $result['data'] ?? null;
        }) ?? [];
    }
}
