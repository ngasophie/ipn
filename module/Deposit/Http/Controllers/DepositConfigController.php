<?php

namespace Module\Deposit\Http\Controllers;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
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
}
