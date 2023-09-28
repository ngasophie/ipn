<?php

namespace Module\Deposit\Services;

use App\Services\HRM\HrmService;
use App\Support\AdminLogHelper;
use App\Support\Constants\AppErrorCodes;
use App\Support\Enums\ErpUserGroups;
use App\Support\GraphqlQueries\DepartmentAndLocationQueries;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Module\Deposit\Export\DepositConfigExport;
use Module\Deposit\Http\Resources\DepositConfigExportResource;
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
    ) {
        $this->depositConfigRepository         = $depositConfigRepository;
        $this->positionDepositConfigRepository = $positionDepositConfigRepository;
        $this->workTypeDepositConfigRepository = $workTypeDepositConfigRepository;
        $this->regionDepositConfigRepository   = $regionDepositConfigRepository;
        $this->provinceDepositConfigRepository = $provinceDepositConfigRepository;
        $this->stationDepositConfigRepository  = $stationDepositConfigRepository;
    }

    public function migrateDataConfigByDepartment($data)
    {
        $dataUpdate = [
            'department_id'      => $data['department_id'],
            'payment_money'      => $data['payment_money'],
            'receivable_at_work' => $data['receivable_at_work'],
            'from'               => $data['from'],
            'to'                 => $data['to'],
            'is_deleted'         => 0,
            'created_by'         => $data['created_by'],
            'modified_by'        => $data['modified_by'],
            'created'            => $data['created'],
            'modified'           => $data['modified'],
        ];
        if (!empty($data['id'])) {
            $dataUpdate = [...$dataUpdate, ...['id' => $data['id']]];
        }

        return $this->depositConfigRepository->create($dataUpdate);
    }

    public function migrateData()
    {
        try {
            $response       = HrmService::graphQl(DepositConfigQueries::DepositConfigListing(['status' => 'enable']));
            $configIds      = Arr::pluck($response['data']['DepositConfigListing']['data'], 'id');
            $depositConfigs = $this->depositConfigRepository->getConfigByIds($configIds);
            foreach ($response['data']['DepositConfigListing']['data'] as $item) {
                try {
                    DB::beginTransaction();
                    // Lưu theo department
                    if (!empty($item['department_id'])) {
                        $validate = $this->validateDataUpdateConfig([
                            'department_id' => $item['department_id'],
                            'position_ids'  => array_filter(explode(',', $item['position_ids'])),
                            'work_type_ids' => array_filter(explode(',', $item['work_type_id'])),
                            'region'        => $item['region'],
                            'province_ids'  => array_filter(explode(',', $item['provinceId'])),
                            'station_ids'   => array_filter(explode(',', $item['stationId'])),
                        ]);
                        if ($validate['success']) {
                            $depositConfig = $depositConfigs->where('id', $item['id'])->first();
                            if ($depositConfig) {
                                $this->deleteDataConfig($item['id']);
                            } else {
                                $depositConfig = $this->migrateDataConfigByDepartment($item);
                            }

                            $this->insertDataConfig($depositConfig->id, $validate['data']['position_ids'] ?? [], $validate['data']['work_type_ids'] ?? [], $item['region'], array_filter(explode(',', $item['provinceId'])) ?? [], $validate['data']['station_ids'] ?? []);
                        }
                    }
                    DB::commit();
                } catch (\Throwable $e) {
                    DB::rollBack();
                }
            }

            return [
                'success' => true,
                'data'    => [],
            ];
        } catch (\Throwable $e) {
            report($e);

            return [
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_1000,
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
        $depositConfigInfos = $this->depositConfigRepository->getConfigByIds($depositConfigsIds, 'desc');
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
            'created_by'        => Auth::id(),
            'modified_by'       => Auth::id(),
            'created'           => date(config('config.datetime_format')),
            'modified'          => date(config('config.datetime_format')),
        ];
        $workTypeDataInsert = [];
        foreach ($positionInsert as $item) {
            $res = $this->positionDepositConfigRepository->create([...$initData,
                'position_id' => $item['id'],
            ]);
            foreach ($workTypeInsert as $wt) {
                if ($item['group_type'] == $wt['group_type']) {
                    $workTypeDataInsert[] = [...$initData,
                        'position_deposit_config_id' => $res->id,
                        'work_type_id'               => $wt['id'],
                    ];
                }
            }
        }
        $this->workTypeDepositConfigRepository->insert($workTypeDataInsert);

        if (!empty($regionInsert)) {
            $region = $this->regionDepositConfigRepository->create([...$initData,
                'region' => $regionInsert,
            ]);
        }
        $stationDataInsert = [];
        foreach ($provinceInsert as $item) {
            $provinceConfig = $this->provinceDepositConfigRepository->create([...$initData,
                'province_id'              => $item,
                'region_deposit_config_id' => !empty($region) ? $region->id : null,
            ]);
            foreach ($stationInsert as $station) {
                if ($station['province']['id'] == $item) {
                    $stationDataInsert[] = [...$initData,
                        'province_deposit_config_id' => $provinceConfig->id,
                        'station_id'                 => $station['id'],
                    ];
                }
            }
        }
        if (empty($provinceInsert)) {
            foreach ($stationInsert as $item) {
                $stationDataInsert[] = [...$initData,
                    'station_id' => $item['id'],
                ];
            }
        }
        $this->stationDepositConfigRepository->insert($stationDataInsert);
        AdminLogHelper::insertLog([
            'file_info'     => self::class . ':' . __LINE__,
            'fromable_type' => DepositConfig::class,
            'fromable_id'   => $depositId,
            'admin_id'      => 1,
            'table'         => 'deposit_configs',
            'action'        => AdminLogHelper::INSERT,
            'data_before'   => json_encode([]),
            'data_after'    => json_encode([
                'positions'  => $positionInsert,
                'work_types' => $workTypeInsert,
                'region'     => $regionInsert,
                'provinces'  => $provinceInsert,
                'stations'   => $stationInsert,
            ]),
        ]);
    }

    public function deleteDataConfig($depositId)
    {
        $this->positionDepositConfigRepository->deleteByDeposit($depositId);

        $this->workTypeDepositConfigRepository->deleteByDeposit($depositId);

        $this->regionDepositConfigRepository->deleteByDeposit($depositId);

        $this->provinceDepositConfigRepository->deleteByDeposit($depositId);

        $this->stationDepositConfigRepository->deleteByDeposit($depositId);
    }

    public function validateDataUpdateConfig($dataUpdate)
    {
        $hrmService = resolve(HrmService::class);
        $res        = $hrmService->graphQl(DepartmentAndLocationQueries::queryDepartmentAndLocationQueries([
            'department_id' => $dataUpdate['department_id'],
            'position_ids'  => implode(',', $dataUpdate['position_ids']),
            'work_type_ids' => implode(',', $dataUpdate['work_type_ids']),
            'region'        => $dataUpdate['region'],
            'province_ids'  => !empty($dataUpdate['province_ids']) ? implode(',', $dataUpdate['province_ids']) : null,
            'station_ids'   => !empty($dataUpdate['station_ids']) ? implode(',', $dataUpdate['station_ids']) : -1,
        ]))['data'];
        // Check department exist
        $department =  $res['Department']['id'];
        $positions =  $res['PositionListing']['data'];
        $workTypes =  $res['WorkTypeListing']['data'];
        $provinces =  $res['ProvinceListing']['data'];
        $stations =  $res['StationListing']['data'];
        $provinceByStation = Arr::pluck($stations, 'province');
        $provinceIdByStation = Arr::pluck($provinceByStation, 'id');

        if ($dataUpdate['department_id'] != $department) {
            return [
                'success'   => false,
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_4006,
            ];
        }
        if (array_diff($dataUpdate['position_ids'], Arr::pluck($positions, 'id'))) {
            return [
                'success'   => false,
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_4007,
            ];
        }
        if (array_diff($dataUpdate['work_type_ids'], Arr::pluck($workTypes, 'id'))) {
            return [
                'success'   => false,
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_4008,
            ];
        }
        if (array_diff(Arr::pluck($positions, 'group_type'), Arr::pluck($workTypes, 'group_type')) || array_diff(Arr::pluck($workTypes, 'group_type'), Arr::pluck($positions, 'group_type'))) {
            return [
                'success'   => false,
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_4008,
            ];
        }
        if (array_diff($dataUpdate['province_ids'], Arr::pluck($provinces, 'id'))) {
            return [
                'success'   => false,
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_4009,
            ];
        }
        if (array_diff($dataUpdate['station_ids'], Arr::pluck($stations, 'id')) || array_diff($provinceIdByStation, Arr::pluck($provinces, 'id'))) {
            return [
                'success'   => false,
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_4010,
            ];
        }

        return [
            'success' => true,
            'data'    => [
                'department_id'  => $department,
                'position_ids'   => $positions,
                'work_type_ids'  => $workTypes,
                'region'         => $dataUpdate['region'] ?? [],
                'province_ids'   => $provinces,
                'station_ids'    => $stations,
            ],
        ];
    }

    public function updateConfig($data)
    {
        try {
            DB::beginTransaction();

            $depositConfig = $this->depositConfigRepository->getConfigByIds([$data['id']])->first();
            if (!$depositConfig) {
                return [
                    'success'   => false,
                    'error'     => true,
                    'errorCode' => AppErrorCodes::CODE_4005,
                ];
            }
            $existConfig = $this->checkExistConfig($data, $depositConfig->id);
            if (!$existConfig['success'])
            {
                return $existConfig;
            }
            // Validate department
            $validate = $this->validateDataUpdateConfig($data);

            if (!$validate['success']) {
                return $validate;
            }
            $this->depositConfigRepository->update($data['id'], [
                'department_id'      => $data['department_id'],
                'from'               => !empty($data['from']) ? $data['from'] : now(),
                'to'                 => !empty($data['to']) ? $data['to'] : null,
                'payment_money'      => $data['payment_money'],
                'receivable_at_work' => $data['receivable_at_work'],
            ]);
            $this->deleteDataConfig($data['id']);
            $this->insertDataConfig($data['id'], $validate['data']['position_ids'] ?? [], $validate['data']['work_type_ids'] ?? [], $data['region'], $data['province_ids'] ?? [], $validate['data']['station_ids'] ?? []);

            DB::commit();

            AdminLogHelper::insertLog([
                'file_info'     => self::class . ':' . __LINE__,
                'fromable_type' => DepositConfig::class,
                'fromable_id'   => $data['id'],
                'admin_id'      => 1,
                'table'         => 'deposit_configs',
                'action'        => AdminLogHelper::UPDATE,
                'data_before'   => json_encode($depositConfig->toArray()),
                'data_after'    => json_encode($data),
            ]);

            return ['success' => true, 'data' => []];
        } catch (\Throwable $e) {
            DB::rollBack();

            return ['success' => false, 'error' => true, 'errorCode' => AppErrorCodes::CODE_1000];
        }
    }

    public function deleteConfig($id)
    {
        $existConfig = $this->depositConfigRepository->getById($id);
        if (!$existConfig) {
            return [
                'success'   => false,
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_4005,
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
            'data_after'    => json_encode($deleteConfig->toArray()),
        ]);

        return ['success' => true, 'data' => []];
    }

    public function exportConfig()
    {
        $export           = new DepositConfigExport();

        return Excel::download($export, 'config_cọc.xlsx');
    }

    public function convertDataConfig()
    {
        $configs = $this->depositConfigRepository->getAll();
        $result  = [];
        // Gộp department, position, worktype, province, station để chỉ call 1 api
        $departments     = $configs->pluck('department_id')->toArray();
        $positions       = $configs->pluck('position_ids')->toArray();
        $workTypes       = $configs->pluck('work_type_ids')->toArray();
        $provinces       = $configs->pluck('province_ids')->toArray();
        $stations        = $configs->pluck('station_ids')->toArray();
        $positionQueries = [];
        foreach ($positions as $position) {
            $positionQueries = [...$positionQueries, ...array_filter(explode(',', $position))];
        }
        $workTypeQueries = [];
        foreach ($workTypes as $workType) {
            $workTypeQueries = [...$workTypeQueries, ...array_filter(explode(',', $workType))];
        }
        $provinceQueries = [];
        foreach ($provinces as $province) {
            $provinceQueries = [...$provinceQueries, ...array_filter(explode(',', $province))];
        }
        $stationsQueries = [];
        foreach ($stations as $station) {
            $stationsQueries = [...$stationsQueries, ...array_filter(explode(',', $station))];
        }
        $response = HrmService::graphQl(DepartmentAndLocationQueries::queryDepartmentAndLocationInfoQueries([
            'department_ids' => implode(',', array_unique($departments)),
            'position_ids'   => implode(',', array_unique($positionQueries)),
            'work_type_ids'  => implode(',', array_unique($workTypeQueries)),
            'province_ids'   => implode(',', array_unique($provinceQueries)),
            'station_ids'    => implode(',', array_unique($stationsQueries)),
            'limit'          => count($stationsQueries),
        ]))['data'];

        foreach ($configs as $config) {
            $result[] = DepositConfigExportResource::make($config, [
                'departments' => collect($response['DepartmentListing']['data']),
                'positions'   => collect($response['PositionListing']['data']),
                'workTypes'   => collect($response['WorkTypeListing']['data']),
                'provinces'   => collect($response['ProvinceListing']['data']),
                'stations'    => collect($response['StationListing']['data']),
            ])->resolve();
        }

        return collect($result);
    }

    public function checkExistConfig($data, $idUpdate = null)
    {
        if (!empty($data['position_ids'])) {
            sort($data['position_ids']);
        }
        if (!empty($data['work_type_ids'])) {
            sort($data['work_type_ids']);
        }
        if (!empty($data['province_ids'])) {
            sort($data['province_ids']);
        }
        if (!empty($data['station_ids'])) {
            sort($data['station_ids']);
        }
        $depositConfig = $this->depositConfigRepository->checkExistConfig([
            'id' => !empty($idUpdate) ? $idUpdate : null,
            'department_id' => $data['department_id'],
            'position_ids' => !empty($data['position_ids']) ? implode(',', $data['position_ids']) : null,
            'work_type_ids' => !empty($data['work_type_ids']) ? implode(',', $data['work_type_ids']) : null,
            'from' => $data['from'],
            'to' => !empty($data['to']) ? $data['to'] : null,
            'province_ids' => !empty($data['province_ids']) ? implode(',', $data['province_ids']) : null,
            'region' => !empty($data['region']) ? $data['region'] : null,
            'station_ids' => !empty($data['station_ids']) ? implode(',', $data['station_ids']) : null,
        ]);
        if ($depositConfig) {
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4011
            ];
        }

        return ['success' => true];
    }

    public function createConfig($data)
    {
        try {
            DB::beginTransaction();

            $existConfig = $this->checkExistConfig($data);
            if (!$existConfig['success'])
            {
                return $existConfig;
            }
            // Validate department
            $validate = $this->validateDataUpdateConfig($data);

            if (!$validate['success']) {
                return $validate;
            }
            $config = $this->depositConfigRepository->create([
                'department_id' => $data['department_id'],
                'from' => !empty($data['from']) ? $data['from'] : now(),
                'to' => !empty($data['to']) ? $data['to'] : null,
                'payment_money' => $data['payment_money'],
                'receivable_at_work' => $data['receivable_at_work'],
                'created_by' => Auth::id(),
                'modified_by' => Auth::id(),
                'is_deleted' => 0
            ]);
            $this->insertDataConfig($config->id, $validate['data']['position_ids'] ?? [], $validate['data']['work_type_ids'] ?? [], $data['region'], $data['province_ids'] ?? [], $validate['data']['station_ids'] ?? []);

            DB::commit();

            AdminLogHelper::insertLog([
                'file_info'     => self::class . ':' . __LINE__,
                'fromable_type' => DepositConfig::class,
                'fromable_id'   => $config->id,
                'admin_id'      => 1,
                'table'         => 'deposit_configs',
                'action'        => AdminLogHelper::INSERT,
                'data_before'   => json_encode([]),
                'data_after'    => json_encode($data)
            ]);

            return ['success' => true, 'data' => []];
        } catch (\Throwable $e) {
            DB::rollBack();

            return ['success' => false, 'error' => true, 'errorCode' => AppErrorCodes::CODE_1000];
        }
    }

    public function checkPerViewDeposit()
    {
        if (Auth::canPer('deposit.view', throwException: false)) {
            return [
                'success' => true,
                'stations' => []
            ];
        }
        if (in_array(Auth::user()->group_id, [ErpUserGroups::MODULE_MANAGER, ErpUserGroups::DISTRIBUTOR, ErpUserGroups::DIST_CASH])) {
            return [
                'success' => true,
                'station' => [Auth::user()->station_id]
            ];
        }
        if (Auth::user()->group_id == ErpUserGroups::HR) {
            $hrmService = resolve(HrmService::class);
            $stationManagement = $hrmService->interactWithHrm(HrmService::HRM_API['get-station-management'], ['user_id' => Auth::id()])['data'] ?? [];

            if (empty($stationManagement)) {
                return [
                    'success' => false,
                    'stations' => []
                ];
            }

            return [
                'success' => true,
                'stations' => $stationManagement
            ];
        }

        return [
            'success' => false,
            'stations' => []
        ];
    }

    public function getAll()
    {
        $canPer = $this->checkPerViewDeposit();
        if (!$canPer['success']) {
            return [
                'success' => false,
                'error' => AppErrorCodes::CODE_1101
            ];
        }
        $stationManagement = $canPer['stations'];

    }
}
