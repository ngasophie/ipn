<?php

namespace Module\Deposit\Services;

use App\Services\HRM\HrmService;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Facades\DB;
use Module\Deposit\Http\Resources\DepositConfigResource;
use Module\Deposit\Models\DepositConfig;
use Module\Deposit\Repositories\DepositConfigRepository;
use Module\Deposit\Repositories\PositionDepositConfigRepository;
use Module\Deposit\Repositories\ProvinceDepositConfigRepository;
use Module\Deposit\Repositories\RegionDepositConfigRepository;
use Module\Deposit\Repositories\StationDepositConfigRepository;
use Module\Deposit\Repositories\WorkTypeDepositConfigRepository;
use Module\Deposit\Supports\GraphqlQueries\DepositConfigQueries;

class DepositConfigService
{
    protected $depositConfigRepository;
    protected $positionDepositConfigRepository;
    protected $workTypeDepositConfigRepository;
    protected $regionDepositConfigRepository;
    protected $provinceDepositConfigRepository;
    protected $stationDepositConfigRepository;

    public function __construct(
        DepositConfigRepository $depositConfigRepository,
        PositionDepositConfigRepository $positionDepositConfigRepository,
        WorkTypeDepositConfigRepository $workTypeDepositConfigRepository,
        RegionDepositConfigRepository $regionDepositConfigRepository,
        ProvinceDepositConfigRepository $provinceDepositConfigRepository,
        StationDepositConfigRepository $stationDepositConfigRepository
    )
    {
        $this->depositConfigRepository = $depositConfigRepository;
        $this->positionDepositConfigRepository = $positionDepositConfigRepository;
        $this->workTypeDepositConfigRepository = $workTypeDepositConfigRepository;
        $this->regionDepositConfigRepository = $regionDepositConfigRepository;
        $this->provinceDepositConfigRepository = $provinceDepositConfigRepository;
        $this->stationDepositConfigRepository = $stationDepositConfigRepository;
    }

    public function migrateDataConfigByDepartment($data)
    {
        return $this->depositConfigRepository->create([
            'department_id' => $data['department_id'],
            'payment_money' => $data['payment_money'],
            'receivable_at_work' => $data['receivable_at_work'],
            'from' => $data['from'],
            'to' => $data['to'],
            'is_deleted' => 0,
            'created_by' =>$data['created_by'],
            'modified_by' => $data['modified_by'],
            'created' => $data['created'],
            'modified' => $data['modified'],
        ]);
    }

    public function migrateDataConfigByPosition($data)
    {
        return $this->positionDepositConfigRepository->create([
            'deposit_config_id' => $data['deposit_config_id'],
            'position_id' => $data['position_id'],
            'created_by' =>$data['created_by'],
            'modified_by' => $data['modified_by'],
            'created' => $data['created'],
            'modified' => $data['modified'],
        ]);
    }

    public function migrateDataConfigByWorkType($data)
    {
        return $this->workTypeDepositConfigRepository->create([
            'deposit_config_id' => $data['deposit_config_id'],
            'position_deposit_config_id' => $data['position_config_id'],
            'work_type_id' => $data['work_type_id'],
            'created_by' =>$data['created_by'],
            'modified_by' => $data['modified_by'],
            'created' => $data['created'],
            'modified' => $data['modified'],
        ]);
    }

    public function migrateDataConfigByRegion($data)
    {
        return $this->regionDepositConfigRepository->create([
            'deposit_config_id' => $data['deposit_config_id'],
            'region' => $data['region'],
            'created_by' =>$data['created_by'],
            'modified_by' => $data['modified_by'],
            'created' => $data['created'],
            'modified' => $data['modified'],
        ]);
    }

    public function migrateDataConfigByProvince($data)
    {
        return $this->provinceDepositConfigRepository->create([
            'deposit_config_id' => $data['deposit_config_id'],
            'region_deposit_config_id' => $data['region_config_id'],
            'province_id' => $data['province_id'],
            'created_by' =>$data['created_by'],
            'modified_by' => $data['modified_by'],
            'created' => $data['created'],
            'modified' => $data['modified'],
        ]);
    }

    public function migrateDataConfigByStation($data)
    {
        return $this->stationDepositConfigRepository->create([
            'deposit_config_id' => $data['deposit_config_id'],
            'province_deposit_config_id' => $data['province_config_id'],
            'station_id' => $data['station_id'],
            'created_by' =>$data['created_by'],
            'modified_by' => $data['modified_by'],
            'created' => $data['created'],
            'modified' => $data['modified'],
        ]);
    }

    public function migrateData()
    {
        try {
            DB::beginTransaction();

            $response = HrmService::graphQl(DepositConfigQueries::DepositConfigListing(['status' => "enable"]));
            foreach ($response['data']['DepositConfigListing']['data'] as $item) {
                // Lưu theo department
                if (!empty($item['department_id'])) {
                    $depositConfig = $this->migrateDataConfigByDepartment($item);
                    // Lưu theo position_ids
                    if (!empty($item['position_ids'])) {
                        $positionIds = array_filter(explode(',', $item['position_ids']));
                        foreach ($positionIds as $positionId) {
                            $positionDeposit = $this->migrateDataConfigByPosition([...$item, ...['deposit_config_id' => $depositConfig->id, 'position_id' => $positionId]]);
                            // Lưu theo work_type_id
                            if (!empty($item['work_type_id'])) {
                                $workTypeIds = array_filter(explode(',', $item['work_type_id']));
                                foreach ($workTypeIds as $workTypeId) {
                                    $this->migrateDataConfigByWorkType(
                                        [...$item, ...['deposit_config_id' => $depositConfig->id, 'position_config_id' => $positionDeposit->id, 'work_type_id' => $workTypeId]]
                                    );
                                }
                            }
                        }
                    }
                    if (!empty($item['region'])) {
                        $regionConfig = $this->migrateDataConfigByRegion([...$item, ...['deposit_config_id' => $depositConfig->id, 'region' => $item['region']]]);
                        if (!empty($item['provinceId'])) {
                            $provinceIds = array_filter(explode(',', $item['provinceId']));
                            foreach ($provinceIds as $province) {
                                $provinceConfig = $this->migrateDataConfigByProvince([...$item, ...['deposit_config_id' => $depositConfig->id, 'region_config_id' => $regionConfig->id, 'province_id' => $province]]);
                                if (!empty($item['stationId'])) {
                                    $stationIds = array_filter(explode(',', $item['stationId']));
                                    foreach ($stationIds as $station) {
                                        $this->migrateDataConfigByStation([...$item, ...['deposit_config_id' => $depositConfig->id, 'province_config_id' => $provinceConfig->id, 'station_id' => $station]]);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            DB::commit();

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return [
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_1000
            ];
        }

    }

    public function getConfig($data)
    {
        if (empty($data['page'])) {
            $data['page'] = DepositConfig::PAGE;
        }
        if (empty($data['limit'])) {
            $data['limit'] = DepositConfig::LIMIT;
        }
        $result = $this->depositConfigRepository->getConfigByCondition($data);

        $links  = $result->links()->elements;
        $meta   = [
            'total'          => $result->total(),
            'count'          => $result->count(),
            'per_page'       => $result->perPage(),
            'current_page'   => $result->currentPage(),
            'total_pages'    => $result->lastPage(),
            'next_page_url'  => $result->nextPageUrl(),
            'prev_page_url'  => $result->previousPageUrl(),
            'last_page'      => $result->lastPage(),
        ];
        $depositConfigsIds = $result->pluck('id')->toArray();
        $depositConfigInfos = $this->depositConfigRepository->getConfigByIds($depositConfigsIds);
        $res = DepositConfigResource::make($depositConfigInfos)->resolve();

        return [
            'success' => true,
            'data'    => $res,
            'links'   => $links,
            'meta'    => $meta,
        ];
    }
}
