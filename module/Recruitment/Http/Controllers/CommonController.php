<?php

namespace Module\Recruitment\Http\Controllers;

use App\Services\HRM\HrmService;
use App\Support\Constants\AppErrorCodes;
use App\Support\GraphqlQueries\StationQueries;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Module\Recruitment\Services\AddressService;
use Module\Recruitment\Services\EthnicService;
use Module\Recruitment\Services\UserService;

class CommonController extends Controller
{
    private EthnicService $ethnicService;
    private AddressService $addressService;

    private UserService $userService;

    public function __construct(
        EthnicService $ethnicService,
        AddressService $addressService,
        UserService $userService,
    ) {
        $this->ethnicService  = $ethnicService;
        $this->addressService = $addressService;
        $this->userService    = $userService;
    }

    /**
     * @OA\Get(
     *     path="/recruitment/ethenic/list",
     *     tags={"Ethnic"},
     *     summary="Lấy danh sách dân tộc",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getListEthnics(Request $request)
    {
        try {
            $data = $this->ethnicService->getListEthnic();

            return response_success($data, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/nationality/list",
     *     tags={"Nationality"},
     *     summary="Lấy danh sách quốc tịch",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getListNationality(Request $request)
    {
        try {
            $data = $this->ethnicService->getListNationality();

            return response_success($data, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/degree/list",
     *     tags={"Common"},
     *     summary="Lấy danh sách trình độ học vấn cho dropdown list trên app/web",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getListDegree(Request $request)
    {
        try {
            $list = $this->userService->getListDegree();

            return response_success($list, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/marital/list",
     *     tags={"Common"},
     *     summary="Lấy danh sách tình trạng hôn nhân",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getListMarital(Request $request)
    {
        try {
            $list = $this->userService->getListMarital();

            return response_success($list, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/station/list",
     *     tags={"Common"},
     *     summary="Lấy danh sách kho",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getStation(Request $request)
    {
        try {
            //            $list = HrmService::graphQl(StationQueries::queryGetStationById(['id' => 100]));
            $list = HrmService::graphQl(StationQueries::queryGetStationListing());

            return response_success($list, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * API xóa cache phục vụ việc test, xong sẽ xóa hoặc phân quyền lại.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteCache(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
        ]);
        try {
            $key    = $request['key'];
            $result = Cache::delete($key);
            if ($result) {
                return response_success([], "Xóa cache cho key = $key công");
            }

            return response_error(AppErrorCodes::CODE_1000, 'Has error when clear cache');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
