<?php

namespace Module\Deposit\Http\Controllers;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Module\Deposit\Http\Requests\CreateDepositConfigRequest;
use Module\Deposit\Http\Requests\DepositConfigRequest;
use Module\Deposit\Jobs\MigrateDataConfigJob;
use Module\Deposit\Services\DepositConfigService;

class DepositConfigController extends Controller
{
    protected $depositConfigService;
    public function __construct(DepositConfigService $depositConfigService)
    {
        $this->depositConfigService    = $depositConfigService;
    }
    /**
     * @OA\Post(
     *     path="deposit-config/migrate-data",
     *     tags={"DepositConfig"},
     *     summary="API migrate dữ liệu config cọc",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *         )
     *     ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *       )
     *     )
     */
    public function migrateData()
    {
        Auth::user()->canPer('deposit-config.migrate-data');

        try {
            $migrateJob = new MigrateDataConfigJob();
            dispatch($migrateJob);

            return response_success([]);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     security={{"bearer_token":{}}},
     *     path="/deposit-config/get-config",
     *     tags={"DepositConfig"},
     *     summary="API lấy danh sách config cọc",
     *
     *     @OA\Parameter(
     *         description="Miền",
     *         in="query",
     *         name="region",
     *
     *         @OA\Schema(type="string"),
     *     ),
     *
     *     @OA\Parameter(
     *         description="Thành phố",
     *         in="query",
     *         name="province_ids[]",
     *
     *         @OA\Schema(
     *           type="array",
     *
     *           @OA\Items(type="integer")
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         description="Kho",
     *         in="query",
     *         name="station_ids[]",
     *         @OA\Schema(
     *           type="array",
     *
     *           @OA\Items(type="integer")
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         description="Bộ phận",
     *         in="query",
     *         name="department_id",
     *         @OA\Schema(type="integer"),
     *     ),
     *     @OA\Parameter(
     *         description="Vị tri",
     *         in="query",
     *         name="position_ids[]",
     *         @OA\Schema(
     *           type="array",
     *
     *           @OA\Items(type="integer")
     *         )
     *     ),
     *     @OA\Parameter(
     *         description="Loại hình làm việc",
     *         in="query",
     *         name="work_type_ids[]",
     *         @OA\Schema(
     *           type="array",
     *
     *           @OA\Items(type="integer")
     *         )
     *     ),
     *     @OA\Parameter(
     *         description="Page",
     *         in="query",
     *         name="page",
     *         @OA\Schema(type="integer"),
     *     ),
     *     @OA\Parameter(
     *         description="Limit",
     *         in="query",
     *         name="limit",
     *         @OA\Schema(type="integer"),
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      ),
     * )
     */
    public function getConfig(DepositConfigRequest $request)
    {
        Auth::user()->canPer('deposit-config.read');

        try {
            $result = $this->depositConfigService->getConfig($request->only([
                'region',
                'province_ids',
                'station_ids',
                'department_id',
                'position_ids',
                'work_type_ids',
                'page',
                'limit'
            ]));
            if (!empty($result['error'])) {
                return response_error($result['errorCode']);
            }

            return $result;
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post(
     *     security={{"bearer_token":{}}},
     *     path="/deposit-config/update-config",
     *     tags={"DepositConfig"},
     *     summary="Update bản ghi config cọc",
     *
     *     @OA\RequestBody(
     *
     *          @OA\MediaType(
     *              mediaType="application/json",
     *
     *              @OA\Schema(
     *
     *                  @OA\Property(
     *                      property="id",
     *                      type="integer",
     *                      description="Id config"
     *                  ),
     *
     *                  @OA\Property(
     *                      property="department_id",
     *                      type="integer",
     *                      description="Id bộ phận"
     *                  ),
     *                  @OA\Property(
     *                      property="position_ids",
     *                      type="array",
     *                      description="Id vị trí",
     *                      @OA\Items(type="integer")
     *                  ),
     *                  @OA\Property(
     *                      property="work_type_ids",
     *                      type="array",
     *                      description="Id hình thức làm việc",
     *                      @OA\Items(type="integer")
     *                  ),
     *                  @OA\Property(
     *                      property="from",
     *                      type="date",
     *                      description="Từ ngày",
     *                  ),
     *                  @OA\Property(
     *                      property="to",
     *                      type="date",
     *                      description="Đến ngày"
     *                  ),
     *                  @OA\Property(
     *                      property="payment_money",
     *                      type="integer",
     *                      description="Số tiền phải đóng"
     *                  ),
     *                  @OA\Property(
     *                      property="receivable_at_work",
     *                      type="integer",
     *                      description="Số tiền phải đóng lúc nhận việc"
     *                  ),
     *                  @OA\Property(
     *                      property="region",
     *                      type="string",
     *                      description="Miền"
     *                  ),
     *                  @OA\Property(
     *                      property="province_ids",
     *                      type="array",
     *                      description="Thành phố",
     *                      @OA\Items(type="integer")
     *                  ),
     *                  @OA\Property(
     *                      property="station_ids",
     *                      type="array",
     *                      description="Kho",
     *                      @OA\Items(type="integer")
     *                  ),
     *             )
     *         ),
     *         required=true,
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     *     )
     */
    public function updateConfig(DepositConfigRequest $request)
    {
        Auth::user()->canPer('deposit-config.update');
        try {
            $result = $this->depositConfigService->updateConfig($request->only([
                'id',
                'department_id',
                'position_ids',
                'work_type_ids',
                'from',
                'to',
                'payment_money',
                'receivable_at_work',
                'province_ids',
                'region',
                'station_ids'
            ]));
            if (!empty($result['error'])) {
                return response_error($result['errorCode'], $result['message'] ?? '');
            }

            return $result;
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Delete(
     *     security={{"bearer_token":{}}},
     *     path="/deposit-config/delete-config",
     *     tags={"DepositConfig"},
     *     summary="Xoá 1 bản ghi config cọc",
     *
     *     @OA\RequestBody(
     *
     *          @OA\MediaType(
     *              mediaType="application/json",
     *
     *              @OA\Schema(
     *
     *                  @OA\Property(
     *                      property="id",
     *                      type="integer",
     *                      description="Id bản ghi config cọc"
     *                  ),
     *             )
     *         ),
     *         required=true,
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     *     )
     */
    public function deleteConfig(Request $request)
    {
        $request->validate([
            'id' => 'integer'
        ]);
        Auth::user()->canPer('deposit-config.delete');
        try {
            $result = $this->depositConfigService->deleteConfig($request->id);
            if (!empty($result['error'])) {
                return response_error($result['errorCode']);
            }

            return response_success([]);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     security={{"bearer_token":{}}},
     *     path="/deposit-config/export-config",
     *     tags={"DepositConfig"},
     *     summary="API xuất danh sách config cọc",
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      ),
     * )
     */
    public function exportConfig(Request $request)
    {
        $checkPer = Auth::user()->canPer('deposit-config.export', throwException: false);
        if (!$checkPer) {
            return response_error(AppErrorCodes::CODE_1101, httpStatusCode: 403);
        }
        try {
            $result = $this->depositConfigService->exportConfig();
            if (is_array($result) && !empty($result['error'])) {
                return response_error($result['errorCode']);
            }

            return $result;

        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }


    /**
     * @OA\Post(
     *     security={{"bearer_token":{}}},
     *     path="/deposit-config/create-config",
     *     tags={"DepositConfig"},
     *     summary="Tạo bản ghi config cọc",
     *
     *     @OA\RequestBody(
     *
     *          @OA\MediaType(
     *              mediaType="application/json",
     *
     *              @OA\Schema(
     *
     *                  @OA\Property(
     *                      property="department_id",
     *                      type="integer",
     *                      description="Id bộ phận"
     *                  ),
     *                  @OA\Property(
     *                      property="position_ids",
     *                      type="array",
     *                      description="Id vị trí",
     *                      @OA\Items(type="integer")
     *                  ),
     *                  @OA\Property(
     *                      property="work_type_ids",
     *                      type="array",
     *                      description="Id hình thức làm việc",
     *                      @OA\Items(type="integer")
     *                  ),
     *                  @OA\Property(
     *                      property="from",
     *                      type="date",
     *                      description="Từ ngày",
     *                  ),
     *                  @OA\Property(
     *                      property="to",
     *                      type="date",
     *                      description="Đến ngày"
     *                  ),
     *                  @OA\Property(
     *                      property="payment_money",
     *                      type="integer",
     *                      description="Số tiền phải đóng"
     *                  ),
     *                  @OA\Property(
     *                      property="receivable_at_work",
     *                      type="integer",
     *                      description="Số tiền phải đóng lúc nhận việc"
     *                  ),
     *                  @OA\Property(
     *                      property="region",
     *                      type="string",
     *                      description="Miền"
     *                  ),
     *                  @OA\Property(
     *                      property="province_ids",
     *                      type="array",
     *                      description="Thành phố",
     *                      @OA\Items(type="integer")
     *                  ),
     *                  @OA\Property(
     *                      property="station_ids",
     *                      type="array",
     *                      description="Kho",
     *                      @OA\Items(type="integer")
     *                  ),
     *             )
     *         ),
     *         required=true,
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     *     )
     */
    public function createConfig(CreateDepositConfigRequest $request)
    {
        Auth::user()->canPer('deposit-config.create');
        $lockKey = 'cache_lock_create_config_deposit_' . Auth::id();
        try {
            return Cache::lock($lockKey, config('cache.lock'))->block(config('cache.block'), function () use ($request) {
                $result = $this->depositConfigService->createConfig($request->only([
                    'department_id',
                    'position_ids',
                    'work_type_ids',
                    'from',
                    'to',
                    'payment_money',
                    'receivable_at_work',
                    'province_ids',
                    'region',
                    'station_ids'
                ]));
                if (!empty($result['error'])) {
                    return response_error($result['errorCode'], $result['message'] ?? '');
                }

                return response_success([]);
            });
        } catch (LockTimeoutException $e) {
            return response_error(AppErrorCodes::CODE_1009);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
