<?php

namespace Module\Deposit\Http\Controllers;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Routing\Controller;
use Module\Deposit\Http\Requests\DepositHistoryRequest;
use Module\Deposit\Services\DepositService;

class DepositController extends Controller
{
    protected $depositService;
    public function __construct(DepositService $depositService)
    {
        $this->depositService    = $depositService;
    }

    /**
     * @OA\Post(
     *     security={{"bearer_token":{}}},
     *     path="deposit/payment-via-qr",
     *     tags={"Deposit"},
     *     summary="API migrate dữ liệu config cọc",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  required={"ref_bank_id", "user_id", "deposited_money", "bill_id", "created_at"},
     *
     *                  @OA\Property(
     *                      property="ref_bank_id",
     *                      type="string",
     *                      description="Hoá đơn ngân hàng"
     *                  ),
     *
     *                  @OA\Property(
     *                      property="user_id",
     *                      type="integer",
     *                      description="User Id"
     *                  ),
     *
     *                  @OA\Property(
     *                      property="deposited_money",
     *                      type="float",
     *                      description="Số tiền đóng cọc"
     *                  ),
     *
     *                  @OA\Property(
     *                      property="bill_id",
     *                      type="integer",
     *                      description="Bill"
     *                  ),
     *             )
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
    public function paymentViaQR(DepositHistoryRequest $request)
    {
        try {
            $result = $this->depositService->paymentViaQR($request->only([
                'ref_bank_id',
                'user_id',
                'deposited_money',
                'bill_id',
            ]));
            if (!empty($result['error'])) {
                return response_error($result['errorCode'], $result['message']);
            }

            return $result;
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
