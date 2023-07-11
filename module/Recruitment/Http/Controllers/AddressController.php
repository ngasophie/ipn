<?php

namespace Module\Recruitment\Http\Controllers;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Request;
use Module\Recruitment\Services\AddressService;

class AddressController extends Controller
{
    private AddressService $addressService;

    public function __construct(
        AddressService $addressService,
    ) {
        $this->addressService = $addressService;
    }

    /**
     * @OA\Get(
     *     path="/recruitment/address/province",
     *     tags={"Address"},
     *     summary="Lấy danh sách tỉnh",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getListProvince(Request $request)
    {
        $type = $request['type'] ?? null;
        try {
            if ('noi_cap' === $type) {
                $data = $this->addressService->getListPoiIdentityCard();
            } else {
                $data = $this->addressService->getListProvince();
            }

            return response_success($data, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/address/district",
     *     tags={"Address"},
     *     summary="Lấy danh sách Quận/huyện",
     *
     *     @OA\Parameter(
     *         description="Tìm theo id của tỉnh",
     *         in="query",
     *         name="province_id",
     *
     *         @OA\Schema(type="integer"),
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getListDistrict(Request $request)
    {
        $request->validate([
            'province_id' => 'required|numeric',
        ]);
        try {
            $data = $this->addressService->getListDistrictByProvinceId([$request['province_id']]);

            return response_success($data, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/address/get-sub-district",
     *     tags={"Address"},
     *     summary="Lấy danh sách Phường/xã theo Id Quận/huyện",
     *
     *     @OA\Parameter(
     *         description="Tìm theo id của quận/huyện",
     *         in="query",
     *         name="district_id",
     *
     *         @OA\Schema(type="integer"),
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getListSubDistrict(Request $request)
    {
        $request->validate([
            'district_id' => 'required|numeric',
        ]);
        try {
            $data = $this->addressService->getListSubDistrictByDistrictId($request['district_id']);

            return response_success($data, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/address/get-district-with-province",
     *     tags={"Address"},
     *     summary="Lấy danh sách tỉnh và huyện tương ứng",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getListDistrictWithProvince(Request $request)
    {
        try {
            $data = $this->addressService->getListDistrictWithProvince();

            return response_success($data, '');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
