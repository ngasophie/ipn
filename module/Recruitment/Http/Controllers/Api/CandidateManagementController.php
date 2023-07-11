<?php

namespace Module\Recruitment\Http\Controllers\Api;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Module\Recruitment\Http\Controllers\Controller;
use Module\Recruitment\Http\Requests\AddCandidateEvaluationRequest;
use Module\Recruitment\Http\Requests\AddCandidateScheduleRequest;
use Module\Recruitment\Http\Requests\ApproveCandidateRequest;
use Module\Recruitment\Http\Requests\CreateCandidateRequest;
use Module\Recruitment\Http\Requests\GetCandidatesRequest;
use Module\Recruitment\Http\Requests\UpdateCandidateRequest;
use Module\Recruitment\Services\Candidate\CandidateLogService;
use Module\Recruitment\Services\Candidate\CandidateService;
use Module\Recruitment\Supports\Enums\AppointmentTypeEnum;
use OpenApi\Annotations as OA;

class CandidateManagementController extends Controller
{
    private const CACHE_USER_GET_PHONE_TOTAL_LIMIT = 'cache_user_get_phone_person_limit_';
    private const TOTAL_LIMIT                      = 200;

    /**
     * @var CandidateService
     */
    protected $candidateService;

    protected $candidateLogService;

    public function __construct(CandidateService $candidateService, CandidateLogService $candidateLogService)
    {
        $this->candidateService    = $candidateService;
        $this->candidateLogService = $candidateLogService;
    }

    /**
     * @OA\Get(
     *     path="/recruitment/candidates",
     *     security={{"bearer_token":{}}},
     *     tags={"Recruitment"},
     *     summary="Get list of candidates",
     *     description="Returns a list of recruitment candidates",
     *
     *     @OA\Parameter(
     *         name="name",
     *         in="query",
     *         description="Họ tên",
     *         required=false,
     *
     *         @OA\Schema(type="string"),
     *         style="form",
     *         explode=false
     *     ),
     *
     *     @OA\Parameter(
     *         name="email_or_phone",
     *         in="query",
     *         description="Email hoặc số điện thoại",
     *         required=false,
     *
     *         @OA\Schema(type="string"),
     *         style="form",
     *         explode=false
     *     ),
     *
     *     @OA\Parameter(
     *         name="card_id",
     *         in="query",
     *         description="Số cmnd/cccd",
     *         required=false,
     *
     *         @OA\Schema(type="string"),
     *         style="form",
     *         explode=false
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
    public function getCandidates(GetCandidatesRequest $request)
    {
        \Auth::user()->canPer('recruitment.candidate.index');

        try {
            $result = $this->candidateService->getCandidates($request->validated());

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/candidates/count-by-status",
     *     summary="Count candidates by status",
     *     tags={"Recruitment"},
     *     description="Returns a list of recruitment candidates",
     *
     *     @OA\Parameter(
     *         name="name",
     *         in="query",
     *         description="Họ tên",
     *         required=false,
     *
     *         @OA\Schema(type="string"),
     *         style="form",
     *         explode=false
     *     ),
     *
     *     @OA\Parameter(
     *         name="email_or_phone",
     *         in="query",
     *         description="Email hoặc số điện thoại",
     *         required=false,
     *
     *         @OA\Schema(type="string"),
     *         style="form",
     *         explode=false
     *     ),
     *
     *     @OA\Parameter(
     *         name="card_id",
     *         in="query",
     *         description="Số cmnd/cccd",
     *         required=false,
     *
     *         @OA\Schema(type="string"),
     *         style="form",
     *         explode=false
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
    public function countCandidatesByStatus(GetCandidatesRequest $request)
    {
        \Auth::user()->canPer('recruitment.candidate.index');

        try {
            $result = $this->candidateService->countCandidatesByStatus($request->validated());

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function candidateDetail($id)
    {
        \Auth::user()->canPer('recruitment.candidate.detail');

        try {
            $result = $this->candidateService->candidateDetail($id);

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function addCandidate(CreateCandidateRequest $request)
    {
        \Auth::user()->canPer('recruitment.candidate.create');

        try {
            $result = $this->candidateService->addCandidate($request->validated());

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function updateCandidate(UpdateCandidateRequest $request)
    {
        \Auth::user()->canPer('recruitment.candidate.update');

        try {
            $result = $this->candidateService->updateCandidate($request->validated());

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post(
     *     path="candidates/schedule/create",
     *     tags={"Candidate"},
     *     summary="API hẹn lịch ứng viên",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="multipart/form-data",
     *
     *              @OA\Schema(
     *                  required={"type", "appointment_time", "candidate_id"},
     *
     *                  @OA\Property(
     *                      property="candidate_id",
     *                      type="int",
     *                      description="Candidate ID"
     *                  ),
     *                  @OA\Property(
     *                      property="type",
     *                      type="string",
     *                      description="Kiểu đặt lịch"
     *                  ),
     *                  @OA\Property(
     *                      property="station_id",
     *                      type="int",
     *                      description="Station ID"
     *                  ),
     *                  @OA\Property(
     *                      property="appointment_time",
     *                      type="datetime",
     *                      description="Thời gian hẹn lịch"
     *                  ),
     *                  @OA\Property(
     *                      property="send_message",
     *                      type="boolean",
     *                      description="Có gửi message hay không"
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
    public function createCandidateSchedule(AddCandidateScheduleRequest $request)
    {
        Auth::user()->canPer('recruitment.candidate.add-schedule');

        try {
            $result = $this->candidateService->createCandidateSchedule($request->validated());

            if (isset($result['error']) && $result['error']) {
                return response_error($result['errorCode']);
            }

            return response_success($result);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function addCandidateEvaluation(int $id, AddCandidateEvaluationRequest $request)
    {
        \Auth::user()->canPer('recruitment.candidate.evaluation');

        try {
            $result = $this->candidateService->addCandidateEvaluation($id, $request->validated());

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function rejectCandidate(int $id, Request $request)
    {
        \Auth::user()->canPer('recruitment.candidate.reject');

        $request->validate([
            'tag_id' => 'required|int',
            'reason' => 'required|string|max:255',
        ]);

        try {
            $result = $this->candidateService->rejectCandidate($id, $request->only(['tag_id', 'reason']));

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function approveCandidate(int $id, ApproveCandidateRequest $request)
    {
        \Auth::user()->canPer('recruitment.candidate.approve');

        try {
            $result = $this->candidateService->approveCandidate($id, $request->validated());

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    public function cancelCandidate(int $id, Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'tag'    => 'int',
        ]);

        \Auth::user()->canPer('recruitment.candidate.cancel');

        try {
            $result = $this->candidateService->cancelCandidate($id, $request->validated());

            if ($result['success']) {
                return response_success($result['data'], $result['message'] ?? null, $result['extra_data'] ?? []);
            } else {
                return response_error($result['error_code'], $result['message'] ?? null, $result['errors'] ?? [], $result['extra_data'] ?? []);
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/candidates/get-phone",
     *     tags={"Recruitment"},
     *     summary="Lấy thông tin gọi điện của ứng viên",
     *
     *    @OA\Parameter(
     *         name="user_id",
     *         in="query",
     *         description="User id cần lấy",
     *         required=false,
     *
     *         @OA\Schema(type="int"),
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     *  )
     */
    public function getPhone(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'int'],
        ]);

        Auth::user()->canPer('recruitment.user.view-phone-number');

        try {
            // 1 ngay chi duoc phep lay toi da 200 master_profile
            $cacheKey     = self::CACHE_USER_GET_PHONE_TOTAL_LIMIT . Auth::id();
            $listOfIdsGot = json_decode(Cache::get($cacheKey, '[]'), true);
            if (count($listOfIdsGot) > self::TOTAL_LIMIT) {
                return response_error(AppErrorCodes::CODE_1006);
            }

            $result = $this->candidateService->getPhone($request->input('user_id'));

            if (isset($result['error']) && $result['error']) {
                return response_error($result['errorCode']);
            }
            if (!empty($result['ids'])) {
                $listOfIdsGot = array_unique([...$listOfIdsGot, ...$result['ids']], SORT_NUMERIC);
                Cache::put($cacheKey, json_encode($listOfIdsGot), now()->addDay());
            }

            if (isset($result['error']) && $result['error']) {
                return response_error($result['errorCode']);
            }

            return response_success($result);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post(
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/candidates/add-note",
     *     tags={"Recruitment"},
     *     summary="Thêm mới ghi chú cho ứng viên ứng tuyển",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="raw/json",
     *
     *              @OA\Schema(
     *                  required={"candidate_id", "note"},
     *
     *                  @OA\Property(
     *                      description="candidate id",
     *                      property="candidate_id",
     *                      type="string",
     *                  ),
     *                  @OA\Property(
     *                      description="Nội dung ghi chú",
     *                      property="note",
     *                      type="string",
     *                  )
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
    public function addNoteCandidate(Request $request)
    {
        $request->validate([
            'candidate_id' => ['required', 'int'],
            'note'         => ['required', 'string', 'max:500', 'min:1'],
        ]);

        Auth::user()->canPer('recruitment.candidate.add-note');

        try {
            $result = $this->candidateLogService->addNoteCandidate($request->all());

            if (isset($result['error']) && $result['error']) {
                return response_error($result['errorCode']);
            }

            return response_success($result);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Get(
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/candidates/get-schedule",
     *     tags={"Recruitment"},
     *     summary="Lấy thông tin lịch hẹn ứng viên",
     *
     *     @OA\Parameter(
     *         name="candidate_id",
     *         in="query",
     *         description="Candidate id cần lấy",
     *         required=true,
     *
     *         @OA\Schema(type="int"),
     *     ),
     *
     *     @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="type cần lấy",
     *         required=true,
     *
     *         @OA\Schema(type="int"),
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
    public function getCandidateSchedules(Request $request)
    {
        $request->validate([
            'candidate_id' => ['required', 'int'],
            'type'         => ['required', 'string', 'in:' . implode(',', AppointmentTypeEnum::values())],
        ]);

        Auth::user()->canPer('recruitment.candidate.get-schedule');

        try {
            $result = $this->candidateService->getCandidateSchedules($request->all());

            if (isset($result['error']) && $result['error']) {
                return response_error($result['errorCode']);
            }

            return response_success($result);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }

    /**
     * @OA\Post(
     *     security={{"bearer_token":{}}},
     *     path="/recruitment/candidates/add-hr-to-channel",
     *     tags={"Recruitment"},
     *     summary="Vào group chat của ứng viên",
     *
     *     @OA\RequestBody(
     *          required=true,
     *
     *          @OA\MediaType(mediaType="raw/json",
     *
     *              @OA\Schema(
     *                  required={"candidate_id"},
     *
     *                  @OA\Property(
     *                      description="candidate id",
     *                      property="candidate_id",
     *                      type="string",
     *                  )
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
    public function addHrToCandidateChannel(Request $request)
    {
        $request->validate([
            'candidate_id'  => 'required|int',
        ]);

        Auth::user()->canPer('recruitment.candidate.in-channel');

        try {
            $result = $this->candidateService->addHrToCandidateChannel($request->candidate_id);

            if ($result['success']) {
                return response_success($result['data']);
            }

            return response_error($result['error_code']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
