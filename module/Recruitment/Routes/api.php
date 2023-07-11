<?php

use Illuminate\Support\Facades\Route;
use Module\Recruitment\Http\Controllers\AddressController;
use Module\Recruitment\Http\Controllers\CandidateController;
use Module\Recruitment\Http\Controllers\CommonController;
use Module\Recruitment\Http\Controllers\JobController;
use Module\Recruitment\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->group(function () {
});

Route::group([
    'middleware' => 'auth.iam',
    'prefix'     => 'tags',
    'controller' => \Module\Recruitment\Http\Controllers\TagController::class,
], function () {
    Route::post('/create', 'create');
    Route::get('/list', 'getTagsOfUser');
    Route::delete('/delete', 'delete');
    Route::post('/attach', 'attachTagToCandidate');
    Route::delete('/detach', 'detachTagInCandidate');
});

Route::group([
    'middleware' => 'auth.iam',
    'prefix'     => 'candidate',
    'controller' => \Module\Recruitment\Http\Controllers\CandidateController::class,
], function () {
    Route::post('create-candidate-review', 'createOrUpdateCandidateReview');
    Route::get('get-candidate-review', 'getCandidateReview');
    Route::get('get-candidate-info', 'getCandidateInfo');
    Route::post('update-candidate-info', 'updateCandidateInfo');
    Route::post('create-candidate-info', 'createCandidateInfo');
});

// Public APIs (none-authentication)
Route::get('/ping', function () {
    return 'pong';
});

Route::middleware(['enable_query_log', 'throttle:recruitment-api', 'check_device_id'])->group(function () {
    Route::post('/apply', [CandidateController::class, 'apply']);

    // Group các api cần xác thực đăng nhập
    Route::group([
        'middleware' => ['auth:sanctum'],
    ], function () {
        Route::post('/logout', [UserController::class, 'logout']);
        Route::get('/user/get-detail-info', [CandidateController::class, 'getDetailInfo']);
        Route::post('/user/update-info', [CandidateController::class, 'updateInfo']);
        Route::get('getUserInfo', [CandidateController::class, 'getUserInfo']);
        Route::post('/user/upload-identify-image', [UserController::class, 'uploadIdentifyImage']);
        Route::post('/user/upload-face-liveness', [UserController::class, 'uploadFaceLiveness']);
        Route::post('/user/confirm-ekyc-data', [UserController::class, 'confirmEkycData']);
        Route::get('/user/get-identity-info', [UserController::class, 'getIdentityInfo']);
        Route::post('/user/upload-file', [UserController::class, 'uploadFile']);
        Route::post('/user/upload-avatar', [UserController::class, 'uploadAvatar']);
    });

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/upload-documents', [CandidateController::class, 'uploadDocuments']);
    });

    Route::prefix('job')->group(function () {
        Route::get('/list', [JobController::class, 'getJobs']);
        Route::get('/configs', [JobController::class, 'getJobConfig']);
    });

    Route::prefix('station')->group(function () {
        Route::get('/list', [CommonController::class, 'getStation']);
    });

    Route::get('/ethnic/list', [CommonController::class, 'getListEthnics']);
    Route::get('/nationality/list', [CommonController::class, 'getListNationality']);
    Route::get('/address/get-province', [AddressController::class, 'getListProvince']);
    Route::get('/address/get-district', [AddressController::class, 'getListDistrict']);
    Route::get('/address/get-sub-district', [AddressController::class, 'getListSubDistrict']);
    Route::get('/address/get-district-with-province', [AddressController::class, 'getListDistrictWithProvince']);
    Route::get('/degree/list', [CommonController::class, 'getListDegree']);
    Route::get('/marital/list', [CommonController::class, 'getListMarital']);
    Route::post('/manager-cache/delete', [CommonController::class, 'deleteCache']);
});

Route::middleware(['auth:sanctum', 'enable_query_log', 'throttle:recruitment-api'])->group(function () {
    Route::post('/user/confirm-token', [CandidateController::class, 'confirmCandidateToken']);
});

// Các api cho hr, màn quản lý trên web
Route::group([
    'middleware' => ['enable_query_log', 'auth.iam', 'throttle:api'],
    'controller' => \Module\Recruitment\Http\Controllers\Api\CandidateManagementController::class,
], function () {
    Route::prefix('jobs')->group(function () {
        Route::get('/list', [JobController::class, 'getJobs']);
    });
    Route::get('candidates', 'getCandidates'); // Lấy danh sách thông tin ứng viên/ứng tuyển
    Route::get('candidates/count-by-status', 'countCandidatesByStatus'); // Đếm thông tin ứng tuyển theo trạng thái
    Route::post('candidates/add-hr-to-channel', 'addHrToCandidateChannel'); // Huỷ thông tin ứng viên, ứng tuyển

    Route::get('candidates/get-phone', 'getPhone'); // Lấy sđt gọi ứng viên
    Route::post('candidates/add-note', 'addNoteCandidate'); // Thêm ghi chú

    Route::post('candidates', 'addCandidate'); // Thêm thông tin ứng viên mới
    //    Route::get('candidates/{id}', 'candidateDetail'); // Lấy thông tin chi tiết của ứng viên/ứng tuyển
    Route::put('candidates/{id}', 'updateCandidate'); // Cập nhật thông tin ứng viên/ứng tuyển

    Route::post('candidates/schedule/create', 'createCandidateSchedule'); // Đặt lịch liên hệ, lịch hẹn pv, hẹn nhận việc
    Route::get('candidates/get-schedule', 'getCandidateSchedules'); // Lấy thông tin lịch hẹn ứng viên

    Route::post('candidates/{id}/evaluation', 'addCandidateEvaluation'); // Đánh giá ứng viên
    Route::get('candidates/{id}/evaluation', 'getCandidateEvaluations'); // Lấy thông tin lịch hẹn ứng viên

    Route::post('candidates/{id}/reject', 'rejectCandidate'); //  Trượt phỏng vấn
    Route::post('candidates/{id}/approve', 'approveCandidate'); // Đạt phỏng vấn, trúng tuyển
    Route::post('candidates/{id}/onboard', 'onboardCandidate'); // Duyệt ứng viên, tạo hồ sơ nhân viên, hợp đồng,...
    Route::post('candidates/{id}/cancel', 'cancelCandidate'); // Huỷ thông tin ứng viên, ứng tuyển
});

Route::group([
    'middleware' => ['enable_query_log', 'throttle:api'],
    'controller' => \Module\Recruitment\Http\Controllers\Api\CandidateManagementController::class,
], function () {
    Route::get('send-sms', 'sendSms');
});
