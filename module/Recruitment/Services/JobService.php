<?php

namespace Module\Recruitment\Services;

use App\Services\HRM\HrmService;
use App\Support\GraphqlQueries\DocumentQueries;
use Illuminate\Support\Facades\Cache;
use Module\Recruitment\Repositories\JobConfigRepository;
use Module\Recruitment\Repositories\JobRepository;

class JobService
{
    protected const LIMIT_CALL_PAGINATE = 100;

    private const CACHE_LIST_JOB_ID = 'list_job_id';
    private JobRepository $jobRepository;
    private JobConfigRepository $jobConfigRepository;

    /**
     * SgwUserPhoneService constructor.
     */
    public function __construct(
        JobRepository $jobRepository,
        JobConfigRepository $jobConfigRepository,
    ) {
        $this->jobRepository       = $jobRepository;
        $this->jobConfigRepository = $jobConfigRepository;
    }

    public function getListJob()
    {
        return $this->jobRepository->getListActiveJobs(['id', 'name', 'short_desc', 'description'])->toArray();
    }

    public function getJobConfigByGroup($jobId): array
    {
        $configs   = $this->jobConfigRepository->getConfigByJobId($jobId)->toArray();
        $resConfig = [];
        foreach ($configs as $config) {
            $type       = $config['type'];
            $objectType = $config['object_type'];
            if (empty($resConfig[$type])) {
                $resConfig[$type] = [];
            }
            if ('address' === $type && empty($resConfig[$type][$objectType])) {
                $resConfig[$type][$objectType] = [];
            }
            if ('address' === $type) {
                $resConfig[$type][$objectType][] = $config['object_id'];
            } else {
                $resConfig[$type][] = $config['object_id'];
            }
        }

        return $resConfig;
    }

    /**
     * Lấy job config với thông tin chi tiết theo từng group.
     */
    public function getJobConfigByGroupWithDetailInfo(int $jobId): array
    {
        $configs = $this->getJobConfigByGroup($jobId);

        if (empty($configs['address'])) {
            $configs['address'] = [
                'province' => [],
            ];
        }
        $addressService = resolve(AddressService::class);
        $listProvinces  = $addressService->getListProvince();
        if (empty($configs['address']['province'])) {
            $configs['address']['province'] = $listProvinces;
        } else {
            $configs['address']['province'] = array_filter($listProvinces, function ($item) use ($configs) {
                return in_array($item['id'], $configs['address']['province']);
            });
            $configs['address']['province'] = array_values($configs['address']['province']);
        }

        $hrmService     = resolve(HrmService::class);
        $documentsQuery = DocumentQueries::queryGetStationListing([
            'limit'   => self::LIMIT_CALL_PAGINATE,
        ]);
        $documentsData  = $hrmService->graphQl($documentsQuery);
        $documentsData  = $documentsData->json();
        $listDocuments  = $documentsData['data']['DocumentListing']['data'] ?? null;
        if (!empty($configs['prepare-document']) && !empty($listDocuments)) {
            $configs['prepare-document'] = array_filter($listDocuments, function ($item) use ($configs) {
                return in_array($item['id'], $configs['prepare-document']);
            });
            $configs['prepare-document'] = array_values($configs['prepare-document']);
        }

        if (!empty($configs['required-document']) && !empty($listDocuments)) {
            $configs['required-document'] = array_filter($listDocuments, function ($item) use ($configs) {
                return in_array($item['id'], $configs['required-document']);
            });
            $configs['required-document'] = array_values($configs['required-document']);
        }

        return $configs;
    }

    public function getJobByName($jobName)
    {
        $cacheKey = self::CACHE_LIST_JOB_ID. $jobName;

        return Cache::remember($cacheKey, now()->addDay(), function () use ($jobName) {
            return $this->jobRepository->getJobActiveByName($jobName);
        });
    }

    public function getListJobId()
    {
        $cacheKey = self::CACHE_LIST_JOB_ID;

        return Cache::remember($cacheKey, now()->addDay(), function () {
            return $this->jobRepository->getListActiveJobs(['id'])->toArray();
        });
    }
}
