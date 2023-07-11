<?php

namespace Module\Recruitment\Http\Controllers;

use App\Rules\PhoneNumber;
use App\Services\Gchat\GchatService;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Module\Recruitment\Http\Requests\AddOrUpdateCandidateInfoRequest;
use Module\Recruitment\Http\Requests\CreateCandidateReviewRequest;
use Module\Recruitment\Http\Requests\GetCandidateReviewRequest;
use Module\Recruitment\Http\Requests\UploadDocumentRequest;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Models\User;
use Module\Recruitment\Services\Candidate\CandidateService;
use Module\Recruitment\Services\CandidateReviewService;
use Module\Recruitment\Services\UserService;
use Module\Recruitment\Supports\Enums\CandidateDegree;
use Module\Recruitment\Supports\Enums\CandidateMaritalStatus;

class CandidateController extends Controller
{
    private UserService $userService;
    private CandidateService $candidateService;
    private CandidateReviewService $candidateReviewService;

    public function __construct(UserService $userService, CandidateReviewService $candidateReviewService, CandidateService $candidateService)
    {
        $this->userService            = $userService;
        $this->candidateReviewService = $candidateReviewService;
        $this->candidateService       = $candidateService;
    }

    /**
     * @OA\Post(
     *     path="/recruitment/apply",
     *     security={{"bearer_token":{}}, {"device_id":{}}},
     *     tags={"Candidate"},
     *     summary="API ứng tuyển",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"name", "phone", "job_id", "province_id", "district_id"},
     *
     *                  @OA\Property(
     *                      property="name",
     *                      type="string",
     *                      description="Họ tên của ứng viên"
     *                  ),
     *                  @OA\Property(
     *                      property="phone",
     *                      type="string",
     *                      description="SĐT của ứng viên"
     *                  ),
     *                  @OA\Property(
     *                      property="job_id",
     *                      type="integer",
     *                      description="ID của job"
     *                  ),
     *                  @OA\Property(
     *                      property="province_id",
     *                      type="integer",
     *                      description="ID Tp/tỉnh"
     *                  ),
     *                  @OA\Property(
     *                      property="district_id",
     *                      type="integer",
     *                      description="ID quan/huyen"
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
    public function apply(Request $request)
    {
        $request->validate([
            'name'        => 'required|string',
            'phone'       => ['required', new PhoneNumber()],
            'job_id'      => 'required|numeric',
            'province_id' => 'required|numeric',
            'district_id' => 'required|numeric',
        ]);
        $dataApply = [
            'phone'       => $request['phone'],
            'device_id'   => $request->header('device_id'),
            'name'        => $request['name'],
            'job_id'      => $request['job_id'],
            'province_id' => $request['province_id'],
            'district_id' => $request['district_id'],
        ];
        try {
            $result = $this->userService->apply($dataApply);

            if ($result['success']) {
                return response_success($result['data'], 'Chúc mừng bạn đã ứng tuyển thành công!');
            }

            return response_error($result['errorCode']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function getUserInfo(Request $request)
    {
        $userInfo = $request->user()->toArray();

        return response_success($userInfo, 'Lấy thông tin thành công!');
    }

    /**
     * @OA\Post(
     *     path="/recruitment/upload-documents",
     *     summary="Upload user documents",
     *     tags={"User"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *
     *             @OA\Schema(
     *
     *                 @OA\Property(
     *                     property="curriculum_vitae",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 ),
     *
     *                 @OA\Property(
     *                     property="id_card",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 ),
     *
     *                 @OA\Property(
     *                     property="cic_credit_info",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 ),
     *
     *                 @OA\Property(
     *                     property="guarantee_commitment",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 ),
     *
     *                 @OA\Property(
     *                     property="driver_license",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 ),
     *
     *                 @OA\Property(
     *                     property="vehicle_registration_certificate",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 ),
     *
     *                 @OA\Property(
     *                     property="criminal_record_appointment",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 ),
     *
     *                 @OA\Property(
     *                     property="degree",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success"
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="Error",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="error_code",
     *                 type="string"
     *             ),
     *             @OA\Property(
     *                 property="message",
     *                 type="string"
     *             ),
     *             @OA\Property(
     *                 property="errors",
     *                 type="array",
     *
     *                 @OA\Items(
     *                     type="string"
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function uploadDocuments(UploadDocumentRequest $request)
    {
        try {
            $result = $this->userService->uploadDocuments($request->all(), Auth::id(), User::USER_ID_FOR_CANDIDATE_UPDATE_OR_CREATE);
            if ($result['success']) {
                return response_success(message: 'Lưu thông tin hồ sơ thành công!');
            }

            return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? []);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/get-detail-info",
     *     tags={"Candidate"},
     *     summary="API lấy thông tin chi tiết của ứng viên cho màn ứng tuyển sau khi login",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *       )
     *     )
     */
    public function getDetailInfo(Request $request)
    {
        $userInfo = $this->userService->getDetailInfo(Auth::user()->id);

        return response_success($userInfo, 'Lấy thông tin thành công!');
    }

    /**
     * @OA\Get (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/confirm-token",
     *     tags={"Candidate"},
     *     summary="API lấy thông tin chi tiết của ứng viên cho màn ứng tuyển sau khi login",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *       )
     *     )
     */
    public function confirmCandidateToken()
    {
        $userInfo = $this->userService->getBaseUserInfo(Auth::user()->id);

        return response_success($userInfo, 'Xác thực ứng viên thành công!');
    }

    /**
     * @OA\Post (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/update-info",
     *     tags={"Candidate"},
     *     summary="API lấy thông tin chi tiết của ứng viên cho màn ứng tuyển sau khi login",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"name", "phone", "job_id", "province_id", "district_id"},
     *
     *                  @OA\Property(
     *                      property="email",
     *                      type="string",
     *                      description="Email"
     *                  ),
     *                  @OA\Property(
     *                      property="marital_status",
     *                      type="string",
     *                      description="Tình trạng hôn nhn"
     *                  ),
     *                  @OA\Property(
     *                      property="nationality",
     *                      type="integer",
     *                      description="Quốc tịch"
     *                  ),
     *                  @OA\Property(
     *                      property="ethnic",
     *                      type="integer",
     *                      description="Dân tộc"
     *                  ),
     *                  @OA\Property(
     *                      property="degree",
     *                      type="integer",
     *                      description="Trình độ học vấn"
     *                  ),
     *                  @OA\Property(
     *                      property="native_country_province",
     *                      type="string",
     *                      description="ID Nguyên quán - tỉnh/tp"
     *                  ),
     *                  @OA\Property(
     *                      property="native_country_district",
     *                      type="string",
     *                      description="ID Nguyên quán - Quận/ huyện"
     *                  ),
     *                  @OA\Property(
     *                      property="native_country_sub_district",
     *                      type="integer",
     *                      description="ID Nguyên quán - Xã/phường"
     *                  ),
     *                  @OA\Property(
     *                      property="resident_address_province",
     *                      type="integer",
     *                      description="ID Địa chỉ thường trú Tỉnh/TP"
     *                  ),
     *                  @OA\Property(
     *                      property="resident_address_district",
     *                      type="integer",
     *                      description="ID Địa chỉ thường trú Quận/ huyện"
     *                  ),
     *                  @OA\Property(
     *                      property="resident_address_sub_district",
     *                      type="string",
     *                      description="ID Địa chỉ thường trú Xã/phường"
     *                  ),
     *                  @OA\Property(
     *                      property="resident_address_detail",
     *                      type="string",
     *                      description="Địa chỉ thường trú chi tiết"
     *                  ),
     *                  @OA\Property(
     *                      property="current_address_province",
     *                      type="integer",
     *                      description="ID Chỗ ở hiện tại Tỉnh/Tp"
     *                  ),
     *                  @OA\Property(
     *                      property="current_address_district",
     *                      type="integer",
     *                      description="ID Chỗ ở hiện tại Quận/huyện"
     *                  ),
     *                  @OA\Property(
     *                      property="current_address_sub_district",
     *                      type="integer",
     *                      description="ID Chỗ ở hiện tại Phường/xã"
     *                  ),
     *                  @OA\Property(
     *                      property="current_address_detail",
     *                      type="integer",
     *                      description="Chỗ ở hiện tại chi tiết"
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
    public function updateInfo(Request $request)
    {
        $request->validate([
            'email'                         => 'email',
            'ethnic'                        => 'required|string',
            'nationality'                   => 'required|string',
            'native_country_province'       => 'required|numeric',
            'native_country_district'       => 'required|numeric',
            'native_country_sub_district'   => 'required|numeric',
            'resident_address_province'     => 'required|numeric',
            'resident_address_district'     => 'required|numeric',
            'resident_address_sub_district' => 'required|numeric',
            'resident_address_detail'       => 'required|string',
            'current_address_province'      => 'required|numeric',
            'current_address_district'      => 'required|numeric',
            'current_address_sub_district'  => 'required|numeric',
            'current_address_detail'        => 'required|string',
            'marital_status'                => ['required', Rule::enum(CandidateMaritalStatus::class)],
            'degree'                        => ['required', Rule::enum(CandidateDegree::class)],
        ]);

        try {
            $dataUpdate = $request->only([
                'email',
                'ethnic',
                'nationality',
                'native_country_province',
                'native_country_district',
                'native_country_sub_district',
                'resident_address_province',
                'resident_address_district',
                'resident_address_sub_district',
                'resident_address_detail',
                'current_address_province',
                'current_address_district',
                'current_address_sub_district',
                'current_address_detail',
                'marital_status',
                'degree',
            ]);
            $result = $this->userService->updateUserProfile($dataUpdate);

            if ($result['success']) {
                return response_success($result['data'], 'Cập nhật thông tin thành công!');
            }

            return response_error($result['errorCode']);
        } catch (\Exception $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function createOrUpdateCandidateReview(CreateCandidateReviewRequest $request)
    {
        Auth::user()->canPer('recruitment.candidate.create-review');
        try {
            $result = $this->candidateReviewService->createOrUpdateCandidateReview($request->all());

            if ($result['success']) {
                return response_success();
            }

            return response_error($result['error_code']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function getCandidateReview(GetCandidateReviewRequest $request)
    {
        Auth::user()->canPer('recruitment.candidate.get-candidate-review');
        try {
            $result = $this->candidateReviewService->getCandidateReview($request->all());

            return response_success($result);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function getCandidateInfo(Request $request)
    {
        //        Auth::user()->canPer('recruitment.candidate.view-info');
        $request->validate([
            'candidate_id' => 'required|integer:min:1',
        ],
            [],
            [
                'candidate_id' => __('attributes.candidate.candidate_id'),
            ]);

        try {
            $result = $this->candidateService->getCandidateInfo($request->get('candidate_id'));

            return response_success($result, 'lấy thông tin ứng viên thành công');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function createCandidateInfo(AddOrUpdateCandidateInfoRequest $request)
    {
        //        Auth::user()->canPer('recruitment.candidate.create-info');
        try {
            $result = $this->candidateService->createCandidateInfo($request->all());
            if ($result['success']) {
                return response_success([], 'Tạo thông tin ứng viên thành công!');
            }

            return response_error($result['error_code']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function updateCandidateInfo(AddOrUpdateCandidateInfoRequest $request)
    {
        $request->validate(
            [
                'candidate_id' => 'required',
            ],
            [],
            [
                'candidate_id' => __('attributes.candidate.candidate_id'),
            ]
        );
        //        Auth::user()->canPer('recruitment.candidate.update-info');
        try {
            $result = $this->candidateService->updateCandidateInfo($request->all());
            if ($result['success']) {
                return response_success();
            }

            return response_error($result['error_code']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
