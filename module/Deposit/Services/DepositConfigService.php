<?php

namespace Module\Deposit\Services;

use App\Services\HRM\HrmService;
use App\Support\AdminLogHelper;
use App\Support\Constants\AppErrorCodes;
use App\Support\GraphqlQueries\DepartmentAndLocationQueries;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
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
        $existConfig = $this->positionDepositConfigRepository->getByDepositId($data['deposit_config_id'], $data['position_id']);
        if ($existConfig) {
            return $existConfig;
        }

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
        $existConfig = $this->workTypeDepositConfigRepository->getByDepositId($data['deposit_config_id'], $data['position_config_id'], $data['work_type_id']);
        if ($existConfig) {
            return $existConfig;
        }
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
        $existConfig = $this->regionDepositConfigRepository->getByDepositId($data['deposit_config_id'], $data['region']);
        if ($existConfig) {
            return $existConfig;
        }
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
        $existConfig = $this->provinceDepositConfigRepository->getByDepositId($data['deposit_config_id'], $data['region_config_id'], $data['province_id']);
        if ($existConfig) {
            return $existConfig;
        }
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
        $existConfig = $this->stationDepositConfigRepository->getByDepositId($data['deposit_config_id'], $data['province_config_id'], $data['station_id']);
        if ($existConfig) {
            return $existConfig;
        }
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

        $meta   = $result->toArray();
        unset($meta['data']);
        $depositConfigsIds = $result->pluck('id')->toArray();
        $depositConfigInfos = $this->depositConfigRepository->getConfigByIds($depositConfigsIds);
        $res = DepositConfigResource::make($depositConfigInfos)->resolve();

        return [
            'success' => true,
            'data'    => $res,
            'meta'    => $meta,
        ];
    }

    public function insertDataConfig($depositId, $positionInsert, $workTypeInsert, $regionInsert, $provinceInsert, $stationInsert)
    {
        $initData = [
            'deposit_config_id' => $depositId,
            'created_by' => Auth::id(),
            'modified_by' => Auth::id(),
            'created' => date(config('config.datetime_format')),
            'modified' => date(config('config.datetime_format')),
        ];
        foreach ($positionInsert as $item) {
            $res = $this->migrateDataConfigByPosition([...$initData,
                'position_id' => $item['id'],
            ]);
            foreach ($workTypeInsert as $wt) {
                if ($item['group_type'] == $wt['group_type']) {
                    $this->migrateDataConfigByWorkType([...$initData,
                        'position_config_id' => $res->id,
                        'work_type_id' => $wt['id'],
                    ]);
                }
            }
        }

        if (!empty($regionInsert)) {
            $region = $this->migrateDataConfigByRegion([...$initData,
                'region' => $regionInsert,
            ]);
        }

        foreach ($provinceInsert as $item) {
            $this->migrateDataConfigByProvince([...$initData,
                'province_id' => $item,
                'region_config_id' => !empty($region) ? $region->id : null,
            ]);
        }
        foreach ($stationInsert as $item) {
            $this->migrateDataConfigByStation([...$initData,
                'province_config_id' => $item['province']['id'],
                'station_id' => $item['id'],
            ]);
        }
        AdminLogHelper::insertLog([
            'file_info'     => self::class . ':' . __LINE__,
            'fromable_type' => DepositConfig::class,
            'fromable_id'   => $depositId,
            'admin_id'      => 1,
            'table'         => 'deposit_configs',
            'action'        => AdminLogHelper::INSERT,
            'data_before'   => json_encode([]),
            'data_after'    => json_encode([
                'positions' => $positionInsert,
                'work_types' => $workTypeInsert,
                'region' => $regionInsert,
                'provinces' => $provinceInsert,
                'stations' => $stationInsert
            ])
        ]);
    }

    public function deleteDataConfig($depositId, $positionDelete, $workTypeDelete, $regionDelete, $provinceDelete, $stationDelete)
    {
        $this->positionDepositConfigRepository->deleteByDepositAndPositions($depositId, $positionDelete);

        $this->workTypeDepositConfigRepository->deleteByDepositAndWt($depositId, $workTypeDelete);

        $this->regionDepositConfigRepository->deleteByDepositAndRegion($depositId, [$regionDelete]);

        $this->provinceDepositConfigRepository->deleteByDepositAndProvince($depositId, $provinceDelete);

        $this->stationDepositConfigRepository->deleteByDepositAndStation($depositId, $stationDelete);
    }

    public function prepareDataUpdate($newData, $oldData)
    {
        $oldPosition = $oldData['position_ids'] ? explode(',', $oldData['position_ids']) : [];
        $positionAdd = array_diff($newData['position_ids'], $oldPosition);
        $positionRemove = array_diff($oldPosition, $newData['position_ids']);
        $oldWt = $oldData['work_type_ids'] ? explode(',', $oldData['work_type_ids']) : [];
        $workTypeAdd = array_diff($newData['work_type_ids'], $oldWt);
        $workTypeRemove = array_diff($oldWt, $newData['work_type_ids']);
        $regionAdd = !empty($newData['region']) && $newData['region'] != $oldData['region'] ? $newData['region'] : '';
        $regionRemove = !empty($oldData['region']) && $oldData['region'] != $newData['region'] ? $oldData['region'] : '';
        $oldProvince= $oldData['province_ids'] ? explode(',', $oldData['province_ids']) : [];
        $provinceAdd = array_diff($newData['province_ids'], $oldProvince);
        $provinceRemove = array_diff($oldProvince, $newData['province_ids']);
        $oldStation = $oldData['station_ids'] ? explode(',', $oldData['station_ids']) : [];
        $stationAdd = array_diff($newData['station_ids'], $oldStation);
        $stationRemove = array_diff($oldStation, $newData['station_ids']);

        return [
            'position_ids' => [
                'add' => $positionAdd,
                'remove' => $positionRemove
            ],
            'work_type_ids' => [
                'add' => $workTypeAdd,
                'remove' => $workTypeRemove
            ],
            'region' => [
                'add' => $regionAdd,
                'remove' => $regionRemove
            ],
            'province_ids' => [
                'add' => $provinceAdd,
                'remove' => $provinceRemove
            ],
            'station_ids' => [
                'add' => $stationAdd,
                'remove' => $stationRemove
            ],
        ];
    }

    public function validateDataUpdateConfig($dataUpdate)
    {
        $hrmService = resolve(HrmService::class);
        $res = $hrmService->graphQl(DepartmentAndLocationQueries::queryDepartmentAndLocationQueries([
            'department_id' => $dataUpdate['department_id'],
            'position_ids' => implode(',', $dataUpdate['position_ids']),
            'work_type_ids' => implode(',', $dataUpdate['work_type_ids']),
            'region' => $dataUpdate['region'],
            'province_ids' => !empty($dataUpdate['province_ids']) ? implode(',', $dataUpdate['province_ids']) : null,
            'station_ids' => !empty($dataUpdate['station_ids']) ? implode(',', $dataUpdate['station_ids']) : null,
        ]))['data'];
        // Check department exist
        $department =  $res['Department']['id'];
        $positions =  $res['PositionListing']['data'];
        $workTypes =  $res['WorkTypeListing']['data'];
        $provinces =  $res['ProvinceListing']['data'];
        $stations =  $res['StationListing']['data'];

        if ($dataUpdate['department_id'] != $department) {
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4006
            ];
        }
        if (array_diff($dataUpdate['position_ids'], Arr::pluck($positions, 'id'))) {
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4007
            ];
        }
        if (array_diff($dataUpdate['work_type_ids'], Arr::pluck($workTypes, 'id'))) {
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4008
            ];
        }
        if (array_diff(Arr::pluck($positions, 'group_type'), Arr::pluck($workTypes, 'group_type'))) {
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4008
            ];
        }
        if (array_diff($dataUpdate['province_ids'], Arr::pluck($provinces, 'id'))) {
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4009
            ];
        }
        if (array_diff($dataUpdate['station_ids'], Arr::pluck($stations, 'id'))) {
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4010
            ];
        }

        return [
            'success' => true,
            'data' => [
                'department_id'  => $department,
                'position_ids'   => $positions,
                'work_type_ids'  => $workTypes,
                'region'         => $dataUpdate['region']?? [],
                'province_ids'   => $provinces,
                'station_ids'    => $stations,
            ]
        ];
    }

    public function updateConfig($data)
    {

        $this->validateDataUpdateConfig($data);
        try {
            DB::beginTransaction();

            $depositConfig = $this->depositConfigRepository->getConfigByIds([$data['id']])->first();
            if (!$depositConfig) {
                return [
                    'success' => false,
                    'error' => true,
                    'errorCode' => AppErrorCodes::CODE_4005
                ];
            }
            $dataUpdate = $this->prepareDataUpdate($data, $depositConfig->toArray());
            // Validate department
            $validate = $this->validateDataUpdateConfig($data);

            if (!$validate['success']) {
                return $validate;
            }
            $this->depositConfigRepository->update($data['id'], [
                'department_id' => $data['department_id'],
                'from' => !empty($data['from']) ? $data['from'] : now(),
                'to' => !empty($data['to']) ? $data['to'] : null,
                'payment_money' => $data['payment_money'],
                'receivable_at_work' => $data['receivable_at_work'],
            ]);
            $this->insertDataConfig($data['id'], $validate['data']['position_ids'] ?? [], $validate['data']['work_type_ids'] ?? [], $data['region'], $data['province_ids'] ?? [], $validate['data']['station_ids'] ?? []);
            $this->deleteDataConfig($data['id'], $dataUpdate['position_ids']['remove'] ?? [], $dataUpdate['work_type_ids']['remove'] ?? [], $dataUpdate['region']['remove'] ?? null, $dataUpdate['province_ids']['remove'] ?? [], $dataUpdate['station_ids']['remove'] ?? []);

            AdminLogHelper::insertLog([
                'file_info'     => self::class . ':' . __LINE__,
                'fromable_type' => DepositConfig::class,
                'fromable_id'   => $data['id'],
                'admin_id'      => 1,
                'table'         => 'deposit_configs',
                'action'        => AdminLogHelper::UPDATE,
                'data_before'   => json_encode($depositConfig->toArray()),
                'data_after'    => json_encode($dataUpdate)
            ]);
            DB::commit();

            return ['success' => true, 'data' => []];
        } catch (\Exception $e) {
            DB::rollBack();

            return ['success' => false, 'error' => true, 'errorCode' => AppErrorCodes::CODE_1000];
        }
    }

    public function deleteConfig($id)
    {
        $existConfig = $this->depositConfigRepository->getById($id);
        if (!$existConfig) {
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4005
            ];
        }
        $deleteConfig = $this->depositConfigRepository->update($existConfig, ['is_deleted' => DepositConfig::DELETED]);

        AdminLogHelper::insertLog([
            'file_info'     => self::class . ':' . __LINE__,
            'fromable_type' => DepositConfig::class,
            'fromable_id'   => $existConfig->id,
            'admin_id'      => 1,
            'table'         => 'deposit_configs',
            'action'        => AdminLogHelper::UPDATE,
            'data_before'   => json_encode($existConfig->toArray()),
            'data_after'    => json_encode($deleteConfig->toArray())
        ]);

        return ['success' => true, 'data' => []];
    }
}
