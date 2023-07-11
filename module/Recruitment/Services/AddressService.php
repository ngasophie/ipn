<?php

namespace Module\Recruitment\Services;

use App\Contracts\EcomService;
use App\Services\HRM\HrmService;
use App\Support\GraphqlQueries\StationQueries;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Module\Recruitment\Supports\Enums\PoiIdentityCard;

class AddressService
{
    private const CACHE_LIST_PROVINCE_KEY     = 'ADDRESS_LIST_PROVINCES';
    private const CACHE_LIST_DISTRICT_KEY     = 'ADDRESS_LIST_DISTRICTS';
    private const CACHE_LIST_SUB_DISTRICT_KEY = 'ADDRESS_LIST_SUB_DISTRICT';

    /**
     * Lấy các Thành phố/tỉnh thực tế trên bản đồ hành chính Việt Nam.
     *
     * @return array
     */
    public function getListProvince()
    {
        $cacheKey      = self::CACHE_LIST_PROVINCE_KEY;

        return Cache::remember($cacheKey, now()->addDay(), function () {
            $ecomService = resolve(EcomService::class);
            $result      = $ecomService->getListProvince();

            return $result['data'] ?? null;
        }) ?? [];
    }

    public function getListDistrictWithProvince(): array
    {
        $result       = [];
        $listProvince = $this->getListProvince();
        if (empty($listProvince)) {
            return $result;
        }

        foreach ($listProvince as $province) {
            $listDistricts = $this->getListDistrictByProvinceId([$province['id']]);
            foreach ($listDistricts as $district) {
                $result[] = [
                    'name'        => $district['name'] . ', ' . $province['name'],
                    'province_id' => $province['id'],
                    'district_id' => $district['id'],
                ];
            }
        }

        return $result;
    }

    /**
     * Lấy danh sách nơi cấp CMND/CCCD.
     *
     * @return array
     */
    public function getListPoiIdentityCard()
    {
        $listProvinces  = $this->getListProvince();
        $specialAddress = array_map(function (PoiIdentityCard $item) {
            return [
                'id'   => $item->value,
                'name' => $item->getName(),
            ];
        }, PoiIdentityCard::cases());

        return array_merge($specialAddress, $listProvinces);
    }

    /**
     * Lấy các quận/huyện thuộc tỉnh/thành phố thực tế trên bản đồ hành chính Việt Nam.
     *
     * @return array
     */
    public function getListDistrictByProvinceId(array $provinceIds)
    {
        sort($provinceIds);
        $cacheKey      = self::CACHE_LIST_DISTRICT_KEY . implode('-', $provinceIds);

        return Cache::remember($cacheKey, now()->addDay(), function () use ($provinceIds) {
            $ecomService = resolve(EcomService::class);
            $result      = $ecomService->getListDistrictByProvinceId($provinceIds);

            return $result['data'] ?? null;
        }) ?? [];
    }

    /**
     * Lấy các xã/phường thuộc huyện thực tế trên bản đồ hành chính Việt Nam.
     *
     * @return array
     */
    public function getListSubDistrictByDistrictId(int $districtId)
    {
        $cacheKey = self::CACHE_LIST_SUB_DISTRICT_KEY . $districtId;

        return Cache::remember($cacheKey, now()->addDay(), function () use ($districtId) {
            $ecomService = resolve(EcomService::class);
            $result      = $ecomService->getListSubDistrictByDistrictId($districtId);

            return $result['data'] ?? null;
        }) ?? [];
    }

    /**
     * Lấy thông tin tỉnh/thành phố theo id.
     *
     * @return null|array
     */
    public function getProvinceInfoById(?int $id)
    {
        if (empty($id)) {
            return null;
        }
        $provinces = collect($this->getListProvince());

        if ($provinces->isEmpty()) {
            return null;
        }

        return $provinces->where('id', $id)->first();
    }

    /**
     * @throws \RedisException
     *
     * @return Collection
     */
    protected function getExistDistrictsFromCache(bool $subDistrict = false)
    {
        $result = collect();

        $cacheKey  = $subDistrict ? self::CACHE_LIST_SUB_DISTRICT_KEY : self::CACHE_LIST_DISTRICT_KEY;
        $redis     = Redis::connection(config('cache.stores.redis.connection'))->client();
        $exitsKeys = $redis->keys("*{$cacheKey}*");

        if (!empty($exitsKeys)) {
            $exitsKeys = \Arr::map($exitsKeys, function ($item) use ($cacheKey) {
                preg_match("/{$cacheKey}.*/m", $item, $matches);

                return $matches[0];
            });

            $result = collect(\Cache::get($exitsKeys))->collapse();
        }

        return $result;
    }

    /**
     * Lấy thông tin quận/huyện phố theo id.
     *
     * @param null|mixed $provinceId
     *
     * @throws \RedisException
     *
     * @return null|array
     */
    public function getDistrictInfoById(?int $id, $provinceId = null)
    {
        if (empty($id)) {
            return null;
        }
        $districts = $this->getExistDistrictsFromCache()->keyBy('id');

        if (empty($districts[$id]) && !empty($provinceId)) {
            $districts = collect($this->getListDistrictByProvinceId([$provinceId]))->keyBy('id');
        }

        return $districts->get($id);
    }

    /**
     * Lấy thông tin phường/xã phố theo id.
     *
     * @param null|mixed $parentDistrictId
     *
     *@throws \RedisException
     *
     * @return null|array
     */
    public function getSubDistrictInfoById(?int $id, $parentDistrictId = null)
    {
        if (empty($id)) {
            return null;
        }
        $districts = $this->getExistDistrictsFromCache(true)->keyBy('id');

        if (empty($districts[$id]) && !empty($parentDistrictId)) {
            $districts = collect($this->getListSubDistrictByDistrictId($parentDistrictId))->keyBy('id');
        }

        return $districts->get($id);
    }

    public function getDetailAddress($provinceId, $districtId = null, $subDistrictId = null, $separator = ', '): string
    {
        $province = $this->getProvinceInfoById($provinceId);
        if (empty($province)) {
            return '';
        }
        $addressDetails = [$province['name']];
        if ($districtId) {
            $district = $this->getDistrictInfoById($districtId, $provinceId);
            if ($district) {
                $addressDetails[] = $district['name'];
            }
        }
        if ($subDistrictId) {
            $subDistrict = $this->getSubDistrictInfoById($subDistrictId);
            if ($subDistrict) {
                $addressDetails[] = $subDistrict['name'];
            }
        }

        return implode($separator, array_reverse($addressDetails));
    }

    public function getStationById($stationId)
    {
        $hrmService   = resolve(HrmService::class);
        $stationQuery = StationQueries::queryGetStationById([
            'id' => $stationId,
        ]);
        $station = $hrmService->graphQl($stationQuery);
        if (empty($station['data']['Station'])) {
            return null;
        }

        return $station['data']['Station'];
    }
}
