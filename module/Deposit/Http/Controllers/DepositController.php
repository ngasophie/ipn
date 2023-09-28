<?php

namespace Module\Deposit\Http\Controllers;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Request;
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
     *     path="/deposit/payment-via-qr",
     *     tags={"Deposit"},
     *     summary="API đóng cọc qua mã QR",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"ref_bank_id", "user_id", "deposited_money", "bill_id"},
     *
     *                  @OA\Property(
     *                      property="ref_bank_id",
     *                      type="string",
     *                      description="Hoá đơn ngân hàng"
     *                  ),
     *                  @OA\Property(
     *                      property="user_id",
     *                      type="integer",
     *                      description="User Id"
     *                  ),
     *                  @OA\Property(
     *                      property="deposited_money",
     *                      type="integer",
     *                      description="Số tiền đóng cọc"
     *                  ),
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
            $headers = getallheaders();
            unset($headers['Authorization'], $headers['authorization']);
            $result = $this->depositService->paymentViaQR([...$request->only([
                'ref_bank_id',
                'user_id',
                'deposited_money',
                'bill_id',
            ]),
                'request_header' => json_encode($headers),
                'request_body'   => json_encode($request->all()),
            ]);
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
     * @OA\Get(
     *     security={{"bearer_token":{}}},
     *     path="/deposit/generate-qr",
     *     tags={"Deposit"},
     *     summary="API gen mã QR",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *       )
     *     )
     */
    public function generateQr()
    {
        try {
            $result = $this->depositService->generateQr();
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
     * @OA\Get(
     *     security={{"bearer_token":{}}},
     *     path="/deposit/list",
     *     tags={"Deposit"},
     *     summary="API lấy thông tin cọc",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *       )
     *     )
     */
    public function getAll()
    {
        try {
            $result = $this->depositService->getAll();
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
     * @OA\Post(
     *     security={{"bearer_token":{}}},
     *     path="/deposit/update-deposit-by-rule",
     *     tags={"Deposit"},
     *     summary="API tạo/update bản ghi cọc tương ứng với mp",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  required={"master_profile_id", "modified_by"},
     *
     *                  @OA\Property(
     *                      property="master_profile_id",
     *                      type="integer",
     *                      description="Master profile ID"
     *                  ),
     *
     *                  @OA\Property(
     *                      property="modified_by",
     *                      type="integer",
     *                      description="Thay đổi bởi"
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
    public function updateDepositByRule(Request $request)
    {
        $request->validate([
            'master_profile_id' => 'required|integer',
            'modified_by' => 'required|integer'
        ]);
        try {
            $result = $this->depositService->updateDepositByRule($request->master_profile_id, $request->modified_by);
            if (!empty($result['error'])) {
                return response_error($result['errorCode'], $result['message'] ?? '');
            }

            return response_success([]);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
