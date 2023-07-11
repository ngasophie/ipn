<?php

namespace Module\Recruitment\Http\Controllers;

use App\Rules\IdentityCardNumber;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Module\Recruitment\Services\UserDocumentService;
use Module\Recruitment\Services\UserService;
use Module\Recruitment\Supports\Enums\GenderStatus;

class UserController extends Controller
{
    private UserService $userService;
    private UserDocumentService $userDocumentService;

    public function __construct(
        UserService $userService,
        UserDocumentService $userDocumentService,
    ) {
        $this->userService         = $userService;
        $this->userDocumentService = $userDocumentService;
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            $user->currentAccessToken()->delete();
        }

        return response_success([], 'Đăng xuất thành công!');
    }

    /**
     * @OA\Post (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/upload-identify-image",
     *     tags={"User"},
     *     summary="API upload CMND/CCCD xác thực nhân viên",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"front", "back"},
     *
     *                  @OA\Property(
     *                      property="front",
     *                      type="string",
     *                      description="File ảnh CMND/CCCD mặt trước"
     *                  ),
     *                  @OA\Property(
     *                      property="back",
     *                      type="string",
     *                      description="File ảnh CMND/CCCD mặt sau"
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
    public function uploadIdentifyImage(Request $request)
    {
        $request->validate([
            'front' => 'required|file',
            'back'  => 'required|file',
        ]);

        try {
            $result = $this->userService->uploadIdentifyImage($request->all());

            if ($result['success']) {
                return response_success($result['data'], 'Đã cập nhật ảnh CCCD/CMND thành công!');
            }

            return response_error($result['errorCode'], $result['message']);
        } catch (\Exception $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/upload-face-liveness",
     *     tags={"User"},
     *     summary="API upload ảnh face liveness",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"left_face", "front_face", "right_face"},
     *
     *                  @OA\Property(
     *                      property="left_face",
     *                      type="string",
     *                      description="Ảnh mặt bên trái"
     *                  ),
     *                  @OA\Property(
     *                      property="front_face",
     *                      type="string",
     *                      description="Ảnh mặt chính diện"
     *                  ),
     *                  @OA\Property(
     *                      property="right_face",
     *                      type="string",
     *                      description="Ảnh mặt bên phải"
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
    public function uploadFaceLiveness(Request $request)
    {
        $request->validate([
            'left_face'  => 'required|file',
            'front_face' => 'required|file',
            'right_face' => 'required|file',
        ]);

        try {
            $result = $this->userService->uploadFaceLivenessImage($request->all());

            if ($result['success']) {
                return response_success($result['data'], 'Đã cập nhật ảnh khuôn mặt thành công!');
            }

            return response_error($result['errorCode'], $result['message']);
        } catch (\Exception $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/confirm-ekyc-data",
     *     tags={"User"},
     *     summary="API xác nhận thông tin sau khi ekyc",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"card_id", "name", "address", "dob", "expired_date", "gender", "hometown", "date", "source"},
     *
     *                  @OA\Property(
     *                      property="card_id",
     *                      type="string",
     *                      description="Số CMND/CCCD"
     *                  ),
     *                  @OA\Property(
     *                      property="name",
     *                      type="string",
     *                      description="Họ tên"
     *                  ),
     *                  @OA\Property(
     *                      property="address",
     *                      type="string",
     *                      description="Thường trú"
     *                  ),
     *                      @OA\Property(
     *                      property="dob",
     *                      type="date",
     *                      description="Ngày sinh"
     *                  ),
     *                      @OA\Property(
     *                      property="expired_date",
     *                      type="date",
     *                      description="Ngày hết hạn"
     *                  ),
     *                  @OA\Property(
     *                      property="gender",
     *                      type="string",
     *                      description="Giới tính"
     *                  ),
     *                  @OA\Property(
     *                      property="hometown",
     *                      type="string",
     *                      description="Thường trú"
     *                  ),
     *                  @OA\Property(
     *                      property="date",
     *                      type="string",
     *                      description="Ngày cấp"
     *                  ),
     *                  @OA\Property(
     *                      property="source",
     *                      type="string",
     *                      description="Nơi cấp"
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
    public function confirmEkycData(Request $request)
    {
        $request->validate([
            'card_id'      => ['required', new IdentityCardNumber()],
            'name'         => 'required|string',
            'dob'          => 'required|date',
            'address'      => 'required|string',
            'expired_date' => 'date',
            'gender'       => ['required', Rule::enum(GenderStatus::class)],
            'hometown'     => 'required|string',
            'date'         => 'required|date',
            'source'       => 'required|string',
        ]);

        try {
            $result = $this->userService->confirmCardData($request->all());

            if ($result['success']) {
                return response_success($result['data'], 'Đã xác nhận thành công!');
            }

            return response_error($result['errorCode'], $result['message']);
        } catch (\Exception $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/get-identify-info",
     *     tags={"User"},
     *     summary="API lấy thông tin xác thực của nhân viên",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getIdentityInfo(Request $request)
    {
        try {
            $result = $this->userService->getCardDataInfo(Auth::user()->id);

            if ($result['success']) {
                return response_success($result['data'], 'Lấy thông tin thành công!');
            }

            return response_error($result['errorCode'], $result['message']);
        } catch (\Exception $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/upload-file",
     *     tags={"User"},
     *     summary="API upload file tài liệu hồ sơ",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"files"},
     *
     *                  @OA\Property(
     *                      property="files",
     *                      type="array",
     *                      description="Danh sách file upload",
     *
     *                      @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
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
     * )
     */
    public function uploadFile(Request $request)
    {
        $request->validate([
            'files'   => 'required|array',
            'files.*' => 'file',
        ]);

        try {
            $result = $this->userDocumentService->uploadFiles($request['files'], true);
            $data   = array_map(function ($item) {
                return [
                    'path' => $item['path'],
                    'url'  => $item['url'],
                ];
            }, $result['data']);

            if ($result['success']) {
                return response_success($data, 'Upload files thành công!');
            }

            return response_error($result['errorCode'], $result['message']);
        } catch (\Exception $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post (
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/user/upload-avatar",
     *     tags={"User"},
     *     summary="API upload ảnh avatar",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"avatar"},
     *
     *                  @OA\Property(
     *                      property="avatar",
     *                      type="file",
     *                      description="Avatar"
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
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar'  => 'required|file',
        ]);

        try {
            $result = $this->userService->uploadAvatar($request['avatar']);

            if ($result['success']) {
                return response_success($result['data'], 'Đã cập nhật ảnh đại diện thành công!');
            }

            return response_error($result['errorCode'], $result['message']);
        } catch (\Exception $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
