<?php

namespace Module\Recruitment\Services\Candidate;

use App\Contracts\ErpUserService;
use App\Contracts\HrmService;
use App\Jobs\GchatSendMessageJob;
use App\Jobs\SendSmsJob;
use App\Services\ErpUser\ErpUserApiService;
use App\Models\Erp\ErpUser;
use App\Services\Gchat\GchatService;
use App\Support\Constants\AppErrorCodes;
use App\Support\Enums\EmpTeamGroupTypes;
use App\Support\Enums\EmpTeamTypes;
use App\Support\Enums\ErpEmpPositions;
use App\Support\Enums\ErpUserGroups;
use App\Support\GraphqlQueries\DocumentQueries;
use App\Support\GraphqlQueries\MasterProfileQueries;
use App\Support\GraphqlQueries\StationQueries;
use Carbon\CarbonInterval;
use Illuminate\Pagination\AbstractCursorPaginator;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Module\Recruitment\Http\Resources\CandidateInfoResource;
use Module\Recruitment\Http\Resources\CandidateResource;
use Module\Recruitment\Http\Resources\CandidateStatusCountResource;
use Module\Recruitment\Http\Resources\FormatCandidateDataSyncToERP;
use Module\Recruitment\Jobs\CreateChannelRecruitmentJob;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Models\CandidateAppointment;
use Module\Recruitment\Models\CandidateLog;
use Module\Recruitment\Models\CandidateOnboardTask;
use Module\Recruitment\Models\JobConfig;
use Module\Recruitment\Repositories\AppointmentInterviewsRepository;
use Module\Recruitment\Repositories\CandidateAppointmentsRepository;
use Module\Recruitment\Repositories\CandidateLogRepository;
use Module\Recruitment\Repositories\CandidateLogsRepository;
use Module\Recruitment\Repositories\CandidateOnboardTaskRepository;
use Module\Recruitment\Repositories\CandidateRepository;
use Module\Recruitment\Repositories\JobConfigRepository;
use Module\Recruitment\Repositories\JobRepository;
use Module\Recruitment\Repositories\UserProfileRepository;
use Module\Recruitment\Repositories\UserRepository;
use Module\Recruitment\Services\AddressService;
use Module\Recruitment\Supports\Enums\AppointmentTypeEnum;
use Module\Recruitment\Supports\Enums\CandidateGlobalTagEnum;
use Module\Recruitment\Supports\Enums\CandidateStatus;
use Module\Recruitment\Supports\Enums\OnboardTaskEnum;

class CandidateService
{
    protected const LIMIT_CALL_PAGINATE = 100;

    private const VIETNAMESE_LANGUAGE = 'vi';

    /**
     * @var CandidateRepository
     */
    protected $candidateRepository;

    /**
     * @var CandidateLogRepository
     */
    protected $candidateLogRepository;

    protected $candidateAppointmentsRepository;

    protected $candidateLogsRepository;

    protected $jobConfigRepository;

    protected $jobRepository;

    protected $userRepository;
    protected $userProfileRepository;

    protected $appointmentInterviewsRepository;

    public function __construct(
        CandidateRepository $candidateRepository,
        CandidateLogRepository $candidateLogRepository,
        CandidateAppointmentsRepository $candidateAppointmentsRepository,
        CandidateLogsRepository $candidateLogsRepository,
        JobConfigRepository $jobConfigRepository,
        UserRepository $userRepository,
        AppointmentInterviewsRepository $appointmentInterviewsRepository,
        UserProfileRepository $userProfileRepository,
        JobRepository $jobRepository,
    ) {
        $this->candidateRepository             = $candidateRepository;
        $this->candidateLogRepository          = $candidateLogRepository;
        $this->candidateAppointmentsRepository = $candidateAppointmentsRepository;
        $this->candidateLogsRepository         = $candidateLogsRepository;
        $this->jobConfigRepository             = $jobConfigRepository;
        $this->userRepository                  = $userRepository;
        $this->appointmentInterviewsRepository = $appointmentInterviewsRepository;
        $this->userProfileRepository           = $userProfileRepository;
        $this->jobRepository                   = $jobRepository;
    }

    public const CACHE_MANAGED_AREA_TAG      = 'emp_team';
    public const CACHE_USER_MANAGED_AREA_KEY = 'managed_area_of_user#';
    public const CACHE_MANAGED_AREA_TTL      = '1 hours';

    public function checkManagedAreaAndHandleInput($erpUser, array $input): ?array
    {
        if (!$erpUser instanceof ErpUser) {
            $erpUserService = resolve(ErpUserService::class);
            $erpUser        = \Auth::id() == $erpUser ? \Auth::user() : $erpUserService->findOneById($erpUser);
        }

        $originalInput = $input;

        $canViewAll    = $erpUser->can('recruitment.candidate.view.all');
        $canViewByTeam = $erpUser->can('recruitment.candidate.view.by-team');

        $isHeadhunted = $erpUser['profile']['position_job'] == ErpEmpPositions::HEADHUNTED->value;

        if (!$canViewAll && $canViewByTeam && !$isHeadhunted) {
            $teamType = match (ErpUserGroups::from($erpUser['group_id'])) {
                ErpUserGroups::HR, ErpUserGroups::ADMIN_OFFICE => EmpTeamTypes::HR, // Nhân sự hành chính
                default => EmpTeamTypes::BDH, // Ban điều hành, Key person
            };

            $groupType = match (ErpUserGroups::from($erpUser['group_id'])) {
                ErpUserGroups::HR           => EmpTeamGroupTypes::NS, // Nhân sự
                ErpUserGroups::ADMIN_OFFICE => EmpTeamGroupTypes::HC, // Hành chính
                default                     => null,
            };

            $cache_key = static::CACHE_USER_MANAGED_AREA_KEY."{$erpUser['id']}_type#{$teamType->value}_groupType#{$groupType?->value}";
            $cache_ttl = CarbonInterval::createFromDateString(static::CACHE_MANAGED_AREA_TTL);

            $managedAreaOfUser = \Cache::tags(static::CACHE_MANAGED_AREA_TAG)
                ->remember($cache_key, $cache_ttl, function () use ($erpUser, $teamType, $groupType) {
                    $hrmService = resolve(HrmService::class);
                    $response   = $hrmService->getEmpTeamManagedAreaOfUser($erpUser['id'], $teamType->value, $groupType?->value);

                    return $response?->json('data', []);
                });

            if (!empty($managedAreaOfUser)) {
                //$regions   = collect($managedAreaOfUser['regions']);
                $provinces = collect($managedAreaOfUser['provinces']);
                //$stations = collect($managedAreaOfUser['stations']);

                if (empty($input['provinces'])) {
                    $input['provinces'] = $provinces->toArray();
                } else {
                    // Loại ra các tỉnh không thuộc quyền quản lý của authUser.
                    $input['provinces'] = $provinces->intersect($input['provinces'])->toArray();
                }

                if (empty($input['provinces']) && !empty($originalInput['provinces'])) {
                    // Các tỉnh đã chọn không thuộc quyền quản lý suy ra không có ứng viên nào phù hợp.
                    return null;
                }
            }

            if (empty($input['provinces']) && empty($originalInput['provinces'])) {
                // Mặc định chỉ xem được các ứng viên cùng tỉnh với auth user.
                $input['provinces'][] = $erpUser['station']['province_id'];
            }
        }

        /* Nếu không có quyền view all hoặc view theo team thì chỉ xem được các ứng viên do auth user trực tiếp tạo. */
        if ((!$canViewAll && !$canViewByTeam) || $isHeadhunted) {
            $input['created_by'] = $erpUser['id'];
        }

        return $input;
    }

    public function getCandidates($input = []): ?array
    {
        $result = [
            'success'    => true,
            'message'    => null,
            'error_code' => null,
            'errors'     => [],
            'data'       => [],
            'extra_data' => [],
        ];

        if (empty($input['per_page'])) {
            $input['per_page'] = 10; // default 10 record per page
        } elseif ($input['per_page'] > 100) {
            $input['per_page'] = 100; // max 100 record per page
        }

        $input = $this->checkManagedAreaAndHandleInput(\Auth::user(), $input);
        if (null === $input) {
            $result['success']    = false;
            $result['error_code'] = AppErrorCodes::CODE_1011;

            return $result;
        }

        // Eager load relationships data.
        $input['with'] = ['user', 'job', 'appointments', 'tags:tag_id,type,name', 'logs'];

        $data = $this->candidateRepository->getCandidates($input);

        if ($data->isNotEmpty()) {
            if ($data instanceof AbstractPaginator || $data instanceof AbstractCursorPaginator) {
                $result['extra_data'] = $data->toArray();
                unset($result['extra_data']['data']);

                $data = $data->toBase();
            }

            $addressService      = resolve(AddressService::class);
            $candidateLogService = resolve(CandidateLogService::class);

            /** @var Candidate $candidate */
            $data = $data->map(function ($candidate) use ($addressService, $candidateLogService) {
                return CandidateResource::make($candidate)
                    ->additional([
                        'province' => $addressService->getProvinceInfoById($candidate->province_register_id),
                        'district' => $addressService->getDistrictInfoById(
                            $candidate->district_register_id
                        ) ?? $addressService->getSubDistrictInfoById($candidate->district_register_id),
                        'logs' => $candidate->relationLoaded('logs') ? $candidateLogService->formatCandidateLogs(
                            $candidate,
                            $candidate->logs
                        ) : [],
                    ])
                    ->resolve();
            });

            $result['data'] = $data->toArray();
        }

        return $result;
    }

    public function countCandidatesByStatus(array $input = []): ?array
    {
        $result = [
            'success'    => true,
            'message'    => null,
            'error_code' => null,
            'errors'     => [],
            'extra_data' => [],
        ];

        $data = $this->candidateRepository->countCandidatesByStatus($input);

        $result['data'] = CandidateStatusCountResource::make($data)->resolve();

        return $result;
    }

    /**
     * @param Candidate|int $candidate
     *
     * @throws \RedisException
     */
    public function getCandidateDetail($candidate, array $input = [], bool $forceRefresh = false): array
    {
        $result = [
            'success'    => true,
            'message'    => null,
            'error_code' => null,
            'errors'     => [],
            'extra_data' => [],
        ];

        if (!$candidate instanceof Candidate || $forceRefresh) {
            $candidate = $this->candidateRepository->getCandidateDetail($candidate, $input)->first();
        }

        if ($candidate) {
            $addressService      = resolve(AddressService::class);
            $candidateLogService = resolve(CandidateLogService::class);

            $result['data'] = CandidateResource::make($candidate)->additional([
                'province' => $addressService->getProvinceInfoById($candidate->province_register_id),
                'district' => $addressService->getDistrictInfoById(
                    $candidate->district_register_id
                ) ?? $addressService->getSubDistrictInfoById($candidate->district_register_id),
                'logs' => $candidate->relationLoaded('logs') ? $candidateLogService->formatCandidateLogs(
                    $candidate,
                    $candidate->logs
                ) : [],
            ])->resolve();
        } else {
            $result['success']    = false;
            $result['error_code'] = AppErrorCodes::CODE_1201;
        }

        return $result;
    }

    /**
     * @param Candidate|int $candidate
     *
     * @throws \Throwable
     */
    public function rejectCandidate($candidate, array $input): array
    {
        $result = [
            'success'    => true,
            'message'    => null,
            'error_code' => null,
            'errors'     => [],
            'data'       => [],
            'extra_data' => [],
        ];

        /** @var Candidate $candidate */
        if (!$candidate instanceof Candidate) {
            $candidate = $this->candidateRepository->find($candidate);
        }

        if (empty($candidate)) {
            $result['success']    = false;
            $result['error_code'] = AppErrorCodes::CODE_1201;

            return $result;
        }

        $action            = CandidateLog::ACTION_REJECT;
        $currentStatus     = $candidate->status;
        $currentStatusEnum = CandidateStatus::from($currentStatus);

        if (CandidateStatus::REJECTED == $currentStatusEnum) {
            $result['success']    = false;
            $result['error_code'] = AppErrorCodes::CODE_1212;

            return $result;
        }

        \DB::beginTransaction();
        try {
            $newStatus = CandidateStatus::REJECTED->value;

            $candidate->status        = $newStatus;
            $candidate->reject_reason = $input['reason'];
            $candidate->updated_by    = \Auth::id();
            $candidate->saveOrFail();

            if ($tag = $candidate->tagsId()->where('tag_id', $input['tag_id'])->first()) {
                $tag->update([
                    'updated_by' => \Auth::id(),
                    'deleted_at' => null,
                    'deleted_by' => null,
                ]);
            } else {
                $candidate->tagsId()->create([
                    'candidate_id' => $candidate->id,
                    'tag_id'       => $input['tag_id'],
                    'created_by'   => \Auth::id(),
                ]);
            }

            $input['tag_name'] = \Str::lower(CandidateGlobalTagEnum::from($input['tag_id'])->label());
            $input['reason']   = \Str::lower($input['reason']);

            $this->candidateLogRepository->saveCandidateLog(
                $candidate,
                $action,
                __("recruitment::candidate_logs.desc.$action", $input),
                $newStatus,
                $currentStatus,
                'status'
            );

            $sendNotify = $this->sendRejectedNotify($candidate, $input['tag_id']);

            if ($sendNotify) {
                \DB::commit();
            } else {
                \DB::rollBack();

                $result['success']    = false;
                $result['error_code'] = AppErrorCodes::CODE_1206;
            }
        } catch (\Throwable $e) {
            \DB::rollBack();

            report($e);

            $result['success']    = false;
            $result['error_code'] = AppErrorCodes::CODE_1205;
        }

        return $result;
    }

    /**
     * @param Candidate|int $candidate
     *
     * @throws \Throwable
     */
    public function approveCandidate($candidate, array $input): ?array
    {
        $result = [
            'success'    => true,
            'message'    => null,
            'error_code' => null,
            'errors'     => [],
            'data'       => [],
            'extra_data' => [],
        ];

        /** @var Candidate $candidate */
        if (!$candidate instanceof Candidate) {
            $candidate = $this->candidateRepository->find($candidate);
        }

        if (empty($candidate)) {
            $result['success']    = false;
            $result['error_code'] = AppErrorCodes::CODE_1201;

            return $result;
        }

        $action            = CandidateLog::ACTION_APPROVE;
        $currentStatus     = $candidate->status;
        $currentStatusEnum = CandidateStatus::from($currentStatus);

        switch ($currentStatusEnum) {
            case CandidateStatus::CONTACT:
            case CandidateStatus::RECEIVED:
            case CandidateStatus::INTERVIEW:
            case CandidateStatus::EXPECT_JOIN:
                break;
            case CandidateStatus::TAKE_JOB:
                $result['success']    = false;
                $result['error_code'] = AppErrorCodes::CODE_1209;

                return $result;
            default:
                $result['success']    = false;
                $result['error_code'] = AppErrorCodes::CODE_1210;
                $result['extra_data'] = ['status' => $currentStatusEnum->label()];

                return $result;
        }

        // create_profile_and_user, create_contract_order, migration_profile_documents
        $createProfileAndUser = $this->createProfileAndUser($candidate, $input);
        if (!$createProfileAndUser['success']) {
            $result['success']    = false;
            $result['error_code'] = $createProfileAndUser['error_code'];
            $result['message']    = $createProfileAndUser['message'] ?? null;
            $result['extra_data'] = $createProfileAndUser['extra_data'] ?? null;

            return $result;
        }

        $result['data'] = $createProfileAndUser['data'];
        if ($candidate->master_profile_id !== (int) $result['data']['master_profile_id']) {
            $candidate->updateOrFail([
                'master_profile_id' => $result['data']['master_profile_id'],
                'updated_by'        => \Auth::id(),
            ]);
        }

        // migration_ekyc_profile
        $syncEkycProfile = $this->syncEkycProfileToERP($candidate, [
            'master_profile_id' => $result['data']['master_profile_id'],
            'erp_user_id'       => $result['data']['user_id'],
        ]);
        if (!$syncEkycProfile['success']) {
            $result['success']    = false;
            $result['error_code'] = $syncEkycProfile['error_code'];
            $result['message']    = $syncEkycProfile['message'] ?? null;
            $result['extra_data'] = $syncEkycProfile['extra_data'] ?? null;

            return $result;
        }
        $result['data']['ekyc'] = $syncEkycProfile['data'];

        // migration_guardians
        // migration_driver_licenses

        \DB::beginTransaction();
        try {
            $newStatus = CandidateStatus::TAKE_JOB->value;

            $candidate->updateOrFail([
                'status'     => $newStatus,
                'updated_by' => \Auth::id(),
            ]);

            $this->candidateLogRepository->saveCandidateLog(
                $candidate,
                $action,
                __("recruitment::candidate_logs.desc.$action", [
                    'old_value' => CandidateStatus::from($currentStatus)->label(),
                    'new_value' => CandidateStatus::from($newStatus)->label(),
                ]),
                $newStatus,
                $currentStatus,
                'status'
            );

            $onboardDate = !empty($input['onboard_date']) ? Carbon::parse($input['onboard_date']) : Carbon::today();
            $this->candidateLogRepository->saveCandidateLog(
                $candidate,
                CandidateLog::ACTION_ONBOARD,
                __('recruitment::candidate_logs.desc.'.CandidateLog::ACTION_ONBOARD),
                __('recruitment::candidate_logs.new_value.'.CandidateLog::ACTION_ONBOARD, [
                    'onboard_date'      => $onboardDate->format(config('config.date_format_vn')),
                    'master_profile_id' => $result['data']['master_profile_id'],
                    'username'          => $result['data']['username'],
                ]),
            );

            \DB::commit();
        } catch (\Throwable $e) {
            \DB::rollBack();

            report($e);

            $result['success']    = false;
            $result['error_code'] = AppErrorCodes::CODE_1207;
        }

        return $result;
    }

    /**
     * Tạo master profile, user account, emp profile, profile documents, đề xuất hợp đồng.
     *
     * @throws \Throwable createProfileAndUser
     */
    protected function createProfileAndUser(Candidate $candidate, array $input = []): ?array
    {
        $result = [
            'success'    => true,
            'message'    => null,
            'error_code' => null,
            'data'       => [],
        ];

        $onboardTaskRepository = resolve(CandidateOnboardTaskRepository::class);

        $createProfileAndUser = $onboardTaskRepository
            ->findCandidateOnboardTask($candidate->id, OnboardTaskEnum::CREATE_MASTER_PROFILE->value);
        if (empty($createProfileAndUser)) {
            $createProfileAndUser = $onboardTaskRepository->createOrFail([
                'candidate_id'    => $candidate->id,
                'alias'           => OnboardTaskEnum::CREATE_MASTER_PROFILE->value,
                'status'          => CandidateOnboardTask::STATUS_PENDING,
                'additional_info' => ['input' => $input],
                'created_by'      => \Auth::id(),
            ]);
        }

        $contractTask = $onboardTaskRepository
            ->findCandidateOnboardTask($candidate->id, OnboardTaskEnum::CREATE_CONTRACT->value);
        if (empty($contractTask)) {
            $contractTask = $onboardTaskRepository->createOrFail([
                'candidate_id'    => $candidate->id,
                'alias'           => OnboardTaskEnum::CREATE_CONTRACT->value,
                'status'          => CandidateOnboardTask::STATUS_PENDING,
                'additional_info' => ['input' => $input],
                'created_by'      => \Auth::id(),
            ]);
        }

        $profileDocumentTask = $onboardTaskRepository
            ->findCandidateOnboardTask($candidate->id, OnboardTaskEnum::MIGRATION_DOCUMENTS->value);
        if (empty($profileDocumentTask)) {
            $profileDocumentTask = $onboardTaskRepository->createOrFail([
                'candidate_id'    => $candidate->id,
                'alias'           => OnboardTaskEnum::MIGRATION_DOCUMENTS->value,
                'status'          => CandidateOnboardTask::STATUS_PENDING,
                'additional_info' => ['input' => $input],
                'created_by'      => \Auth::id(),
            ]);
        }

        if (!$createProfileAndUser->isDone() || !empty($candidate->master_profile_id)) {
            $ecomService = resolve(\App\Contracts\EcomService::class);

            $data = FormatCandidateDataSyncToERP::make($candidate)->additional(['input' => $input])->resolve();

            $response = $ecomService->createMasterProfileAndUserAccount($data, \Auth::id());

            if (empty($response) || !$response->json('success')) {
                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1208,
                    'message'    => $response?->json('message', ''),
                ];
            }

            $onboardTaskRepository->updateOrFail($createProfileAndUser, [
                'status'          => $response->json('success') ? CandidateOnboardTask::STATUS_COMPLETED : CandidateOnboardTask::STATUS_FAILED,
                'additional_info' => [...$createProfileAndUser->additional_info, ...$response->json()],
                'updated_by'      => \Auth::id(),
            ]);

            $onboardTaskRepository->updateOrFail($contractTask, [
                'status'          => $response->json('data.hr_order_id') ? CandidateOnboardTask::STATUS_COMPLETED : CandidateOnboardTask::STATUS_FAILED,
                'additional_info' => [...$contractTask->additional_info, 'hr_order_id' => $response->json('data.hr_order_id')],
                'updated_by'      => \Auth::id(),
            ]);

            $onboardTaskRepository->updateOrFail($profileDocumentTask, [
                'status'          => $response->json('data.profile_document_id') ? CandidateOnboardTask::STATUS_COMPLETED : CandidateOnboardTask::STATUS_FAILED,
                'additional_info' => [...$contractTask->additional_info, 'profile_document_id' => $response->json('data.profile_document_id')],
                'updated_by'      => \Auth::id(),
            ]);

            $result['data'] = $response->json('data');
        } else {
            $result['data'] = data_get($createProfileAndUser->additional_info, 'data', []);
        }

        return $result;
    }

    /**
     * @throws \Throwable
     */
    public function syncEkycProfileToERP(Candidate $candidate, array $input)
    {
        $result = [
            'success'    => true,
            'message'    => null,
            'error_code' => null,
            'errors'     => [],
            'data'       => [],
            'extra_data' => [],
        ];

        $onboardTaskRepository = resolve(CandidateOnboardTaskRepository::class);

        $ekycTask = $onboardTaskRepository
            ->findCandidateOnboardTask($candidate->id, OnboardTaskEnum::MIGRATION_EKYC_PROFILE->value);
        if (empty($ekycTask)) {
            $ekycTask = $onboardTaskRepository->createOrFail([
                'candidate_id'    => $candidate->id,
                'alias'           => OnboardTaskEnum::MIGRATION_EKYC_PROFILE->value,
                'status'          => CandidateOnboardTask::STATUS_PENDING,
                'additional_info' => ['input' => $input],
                'created_by'      => \Auth::id(),
            ]);
        }

        $ekycId = $candidate->user->profile?->ekyc_id;

        if (!$ekycTask->isDone()) {
            if (empty($ekycId)) {
                $onboardTaskRepository->updateOrFail($ekycTask, [
                    'status'          => CandidateOnboardTask::STATUS_CANCELLED,
                    'additional_info' => ['reason' => 'Không có thông tin ekyc id'],
                    'updated_by'      => \Auth::id(),
                ]);

                return $result;
            }

            $ecomService = resolve(\App\Contracts\EcomService::class);

            $syncEkycReq = $ecomService->syncEkycProfileToERP(
                $ekycId,
                $input['master_profile_id'],
                \Auth::id(),
                $input['erp_user_id'] ?? null
            );

            if (empty($syncEkycReq) || !$syncEkycReq->json('success')) {
                $result['success']    = false;
                $result['error_code'] = AppErrorCodes::CODE_1211;

                if (!empty($syncEkycReq)) {
                    $traceId           = extractErrorTraceId($syncEkycReq->json());
                    $result['message'] = $syncEkycReq->json('message', '');

                    // Add trace ID to message if not exists
                    if (!empty($traceId) && !\Str::contains($result['message'], $traceId, true)) {
                        $result['message'] .= " (Trace ID: $traceId)";
                    }

                    $result['extra_data'] = [
                        'trace_id' => $traceId,
                        'sub_code' => $syncEkycReq->json('code'),
                        'errors'   => $syncEkycReq->json('errors'),
                    ];
                }

                $updateStatus = CandidateOnboardTask::STATUS_FAILED;
            } else {
                $updateStatus = CandidateOnboardTask::STATUS_COMPLETED;

                $result['data'] = $syncEkycReq->json('data', []);
            }

            $onboardTaskRepository->updateOrFail($ekycTask, [
                'status'          => $updateStatus,
                'additional_info' => $ekycTask->additional_info + ['result' => $syncEkycReq?->json()],
                'updated_by'      => \Auth::id(),
            ]);
        }

        return $result;
    }

    /**
     * @param Candidate|int $candidate
     */
    protected function sendRejectedNotify($candidate, int $reason_tag, array $notifyChannels = ['gchat']): bool
    {
        if (!$candidate instanceof Candidate) {
            $candidate = $this->candidateRepository->findOneOrFail($candidate);
        }

        $message = __('recruitment::candidate_notify.thank', ['job_name' => $candidate->job->name]);

        switch ($reason_tag) {
            case CandidateGlobalTagEnum::MISMATCH->value:
                $message .= __('recruitment::candidate_notify.rejected_reason.mismatch');
                break;
            case CandidateGlobalTagEnum::FILLED->value:
                $message .= __('recruitment::candidate_notify.rejected_reason.filled');
                break;
            default:
                return true;
        }

        $success = [];
        if (!empty($candidate->gchat_channel_id)) {
            $success['gchat'] = $this->sendMessageGchatChannel($candidate, $message);
        }

        if (in_array('sms', $notifyChannels) || in_array('all', $notifyChannels)) {
            $useQueue = in_array(true, $success);
            // TODO: implement send sms notify
            $success['sms'] = false;
        }

        if (in_array('email', $notifyChannels) || in_array('all', $notifyChannels)) {
            $useQueue = in_array(true, $success);
            // TODO: implement send email notify
            $success['email'] = false;
        }

        return in_array(true, $success);
    }

    /**
     * @param Candidate|int $candidate
     * @param array|string $desc
     */
    public function sendMessageGchatChannel($candidate, string $message, $desc = null, bool $useQueue = false): bool
    {
        if (!$candidate instanceof Candidate) {
            $candidate = $this->candidateRepository->findOneOrFail($candidate);
        }

        $channel_id = $candidate->gchat_channel_id;

        if (empty($channel_id)) {
            return false;
        }

        if ($useQueue) {
            GchatSendMessageJob::dispatch($channel_id, $message, $desc);

            $result = true;
        } else {
            $response = GchatService::sendMessageToChannel($channel_id, $message, $desc);

            $result = $response['success'] ?? false;
        }

        return $result;
    }

    public function createCandidateSchedule(array $input = [])
    {
        $time        = Carbon::parse($input['appointment_time']);
        $hrmService  = resolve(HrmService::class);
        $userId      = Auth::id();
        $phone       = '';

        $resultPhone = $hrmService->getPhoneByUserId($userId);
        if (!empty($resultPhone['data']['tel']) && $resultPhone['success'] ?? false) {
            $phone = $resultPhone['data']['tel'];
        }

        if (strtotime($time->format('Y-m-d 00:00:00')) < strtotime(date('Y-m-d 00:00:00'))) {
            return [
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_5004,
            ];
        }

        $candidate = $this->candidateRepository->find($input['candidate_id'], [
            'id',
            'master_profile_id',
            'gchat_channel_id',
            'status',
            'user_id',
            'job_id',
        ]);
        if (empty($candidate)) {
            return [
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_5000,
            ];
        }
        // Check xem user đó đã có master_profile chưa mà có trạng thái khác disable.
        if (!empty($candidate->master_profile_id)) {
            $masterProfileQuery = MasterProfileQueries::queryMasterProfileById([
                'id' => $candidate->master_profile_id,
            ]);
            $masterProfile = $hrmService->graphQl($masterProfileQuery);
            $masterProfile = $masterProfile->json();
            if (!empty($masterProfile['data']['MasterProfile']['status'])) {
                if ('disable' != $masterProfile['data']['MasterProfile']['status']) {
                    return [
                        'error'     => true,
                        'errorCode' => AppErrorCodes::CODE_5003,
                    ];
                }
            }
        }

        if ($input['type'] == AppointmentTypeEnum::TYPE_EXPECTED_CONTACT->value) {
            // Liên hệ
            unset($input['station_id']);
            $newValue = __('recruitment::candidate_logs.appointment.type_contact_appointment', [
                'time' => $time->format('H\hi'),
                'date' => $time->format('d.m.Y'),
            ]);
        } else {
            $stationQuery = StationQueries::queryGetStationById([
                'id' => $input['station_id'],
            ]);
            $station = $hrmService->graphQl($stationQuery);
            $station = $station->json();
            if (empty($station['data']['Station'])) {
                return [
                    'error'     => true,
                    'errorCode' => AppErrorCodes::CODE_5002,
                ];
            }
            $station = $station['data']['Station'];

            // Nhận việc,hẹn pv
            $newValue = __('recruitment::candidate_logs.appointment.type_interview_join_appointment', [
                'user'    => Auth::user()->username,
                'action'  => AppointmentTypeEnum::tryFrom($input['type'])?->label(),
                'time'    => $time->format('H\hi'),
                'date'    => $time->format('d.m.Y'),
                'station' => $station['address'],
            ]);
        }

        $input['candidate_id'] = $candidate->id;
        $input['created_by']   = $userId;

        try {
            DB::beginTransaction();

            $candidateAppointment = $this->candidateAppointmentsRepository->getByType($candidate->id, $input['type']);

            if (empty($candidateAppointment)) {
                // Tạo mới
                $candidateAppointment = $this->candidateAppointmentsRepository->create($input);
            } else {
                // Cập nhật
                $input['updated_by']  = $userId;
                $candidateAppointment = $this->candidateAppointmentsRepository->update(
                    $candidateAppointment->id,
                    $input
                );
            }

            // Log thêm hẹn lịch,liên hệ
            $this->candidateLogsRepository->create([
                'candidate_id' => $candidate->id,
                'action'       => CandidateLog::ACTION_EXCEPT_CANDIDATE,
                'new_value'    => $newValue,
                'created_by'   => $userId,
            ]);

            // Nếu có thay đổi trạng thái thì mới cập nhật trạng thái
            if ($candidate->status != AppointmentTypeEnum::tryFrom($input['type'])?->statusCandidate()) {
                $this->candidateRepository->update($candidate->id, [
                    'status'     => AppointmentTypeEnum::tryFrom($input['type'])?->statusCandidate(),
                    'updated_by' => $userId,
                ]);

                // Tạo log
                $this->candidateLogsRepository->create([
                    'candidate_id' => $candidate->id,
                    'action'       => CandidateLog::ACTION_CHANGE_STATUS,
                    'column'       => 'status',
                    'old_value'    => CandidateStatus::tryFrom($candidate->status)?->label(),
                    'new_value'    => CandidateStatus::tryFrom(AppointmentTypeEnum::tryFrom($input['type'])?->statusCandidate())?->label(),
                    'created_by'   => $userId,
                ]);
            }

            // Lưu hoặc cập nhật vào bảng appointment_interviews
            $appointmentInterviews = $this->appointmentInterviewsRepository->getByCandidateId($candidateAppointment->id);
            if (empty($appointmentInterviews)) {
                $this->appointmentInterviewsRepository->create([
                    'appointment_id' => $candidateAppointment->id,
                    'ghtk_user_id'   => $userId,
                    'created_by'     => $userId,
                ]);
            } else {
                $this->appointmentInterviewsRepository->update($appointmentInterviews->id, [
                    'ghtk_user_id' => $userId,
                    'updated_by'   => $userId,
                ]);
            }

            if (!empty($station)) {
                $jobInfoCandidate    = $candidate->job;
                if (!empty($jobInfoCandidate)) {
                    $documentIdsOfJob = $this->jobConfigRepository->getDocumentIdsByJobId($jobInfoCandidate->id);

                    $documents        = $this->getDocumentOfCandidate($input['type'], $documentIdsOfJob);

                    if (empty($documents)) {
                        $documents = __('recruitment::sms.' . CandidateAppointment::CANDIDATE_SMS_DEFAULT);
                    }

                    if (in_array($input['type'], AppointmentTypeEnum::getCanValidateDay()) && $input['send_message']) {
                        $contentSms = $this->getContentSmsForCandidate(
                            $candidateAppointment,
                            $station,
                            $time->format('H\hi'),
                            $time->format('d.m.Y'),
                            $jobInfoCandidate,
                            $documents,
                            $phone
                        );

                        // Khi nào cần gửi sms thì bật lên
                        $userInfoCandidate = $candidate->user;
                        if (!empty($userInfoCandidate?->phone) && !empty($contentSms)) {
                            SendSmsJob::dispatch($userInfoCandidate->phone, $contentSms['content'], $contentSms['data']);
                        }
                    }
                }
            }

            if (!empty($candidate->gchat_channel_id)) {
                $contentSendMessageToGchat = $this->getContentMessageToGchatForCandidate(
                    $candidateAppointment,
                    $station ?? null,
                    $time->format('H\hi'),
                    $time->format('d.m.Y'),
                    $jobInfoCandidate ?? null,
                    $documents ?? null,
                    $phone
                );

                if (!empty($contentSendMessageToGchat)) {
                    GchatSendMessageJob::dispatch($candidate->gchat_channel_id, $contentSendMessageToGchat);
                }
            }

            DB::commit();

            return $candidateAppointment->only('id');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
        }

        return [
            'error'      => true,
            'errorCode'  => AppErrorCodes::CODE_5001,
        ];
    }

    private function getContentMessageToGchatForCandidate(
        $candidateAppointment,
        $station,
        $time,
        $date,
        $jobInfoCandidate,
        $documents,
        $phone,
    ) {
        if (
            AppointmentTypeEnum::TYPE_INTERVIEW->value == $candidateAppointment->type
            || AppointmentTypeEnum::TYPE_EXPECTED_INTERVIEW->value == $candidateAppointment->type
        ) {
            // Hẹn pv
            $contentSms = __('recruitment::message_gchat.' . CandidateAppointment::CANDIDATE_MESSAGE_INTERVIEW, [
                'job_name'  => $jobInfoCandidate?->name,
                'time'      => $time,
                'date'      => $date,
                'station'   => $station['name'] ?? null,
                'address'   => $station['address'] ?? null,
                'documents' => $documents,
                'phone'     => $phone,
            ]);
        } elseif (AppointmentTypeEnum::TYPE_EXPECTED_JOIN->value == $candidateAppointment->type) {
            // Hẹn nhận việc
            $contentSms = __('recruitment::message_gchat.' . CandidateAppointment::CANDIDATE_MESSAGE_JOIN, [
                'job_name'  => $jobInfoCandidate?->name,
                'time'      => $time,
                'date'      => $date,
                'station'   => $station['name'] ?? null,
                'address'   => $station['address'] ?? null,
                'documents' => $documents,
                'phone'     => $phone,
            ]);
        } elseif (AppointmentTypeEnum::TYPE_EXPECTED_CONTACT->value == $candidateAppointment->type) {
            // Hẹn liên hệ
            $contentSms = __('recruitment::message_gchat.' . CandidateAppointment::CANDIDATE_MESSAGE_CONTACT, [
                'time'      => $time,
                'date'      => $date,
            ]);
        }
        if (!empty($contentSms)) {
            $contentSms = preg_replace('/\n|\r|\t/', ' ', $contentSms);

            return trim(preg_replace('/\s+/', ' ', $contentSms));
        }

        return null;
    }

    public function getContentSmsForCandidate(
        $candidateAppointment,
        $station,
        $time,
        $date,
        $jobInfoCandidate,
        $documents,
        $phone
    ) {
        $contentSms['data'] = [
            'job_name'  => $jobInfoCandidate->name,
            'time'      => $time,
            'date'      => $date,
            'station'   => $station['name'],
            'address'   => $station['address'],
            'documents' => $documents,
            'phone'     => $phone,
        ];

        if (
            AppointmentTypeEnum::TYPE_INTERVIEW->value == $candidateAppointment->type
            || AppointmentTypeEnum::TYPE_EXPECTED_INTERVIEW->value == $candidateAppointment->type
        ) {
            // Hẹn pv
            $contentSms['content'] = __('recruitment::sms.' . CandidateAppointment::CANDIDATE_SMS_INTERVIEW, [
                'job_name'  => $jobInfoCandidate->name,
                'time'      => $time,
                'date'      => $date,
                'station'   => $station['name'],
                'address'   => $station['address'],
                'documents' => $documents,
                'phone'     => $phone,
            ]);
            $contentSms['data']['type'] = AppointmentTypeEnum::TYPE_INTERVIEW->value;
        } elseif (AppointmentTypeEnum::TYPE_EXPECTED_JOIN->value == $candidateAppointment->type) {
            // Hẹn nhận việc
            $contentSms['content'] = __('recruitment::sms.' . CandidateAppointment::CANDIDATE_SMS_JOIN, [
                'job_name'  => $jobInfoCandidate->name,
                'time'      => $time,
                'date'      => $date,
                'station'   => $station['name'],
                'address'   => $station['address'],
                'documents' => $documents,
                'phone'     => $phone,
            ]);
            $contentSms['data']['type'] = AppointmentTypeEnum::TYPE_EXPECTED_JOIN->value;
        }

        return $contentSms ?? [];
    }

    public function getPhone($userId)
    {
        $user = $this->userRepository->find($userId, ['phone']);

        if (empty($user)) {
            return [
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_5000,
            ];
        }

        return $user->toArray();
    }

    public function getCandidateSchedules($input)
    {
        $data = $this->candidateAppointmentsRepository->first([
            'type'         => $input['type'],
            'candidate_id' => $input['candidate_id'],
        ]);

        $candidate = $this->candidateRepository->find($input['candidate_id']);

        if (empty($data) || empty($candidate)) {
            return [
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_5000,
            ];
        }

        $result = $data->only(['candidate_id', 'type', 'station_id', 'appointment_time']);
        if ($input['type'] == AppointmentTypeEnum::TYPE_EXPECTED_CONTACT->value) {
            return $result;
        }

        $hrmService         = resolve(HrmService::class);

        $time               = Carbon::parse($data['appointment_time']);
        $jobInfoCandidate   = $candidate->job;
        $documentIdsOfJob   = $this->jobConfigRepository->getDocumentIdsByJobId($jobInfoCandidate->id);
        $documents          = $this->getDocumentOfCandidate($input['type'], $documentIdsOfJob);
        $phone              = '';

        $resultPhone = $hrmService->getPhoneByUserId($data->updated_by ?? $data->created_by);
        if (!empty($resultPhone['data']['tel']) && $resultPhone['success'] ?? false) {
            $phone = $resultPhone['data']['tel'];
        }

        $contentSms = $this->getContentSmsForCandidate(
            $data,
            [
                'name'    => ':station',
                'address' => ':address',
            ],
            ':time',
            ':date',
            $jobInfoCandidate,
            $documents,
            $phone
        );

        $message = '';
        if (!empty($contentSms['content'])) {
            $message = Str::ascii($contentSms['content'], self::VIETNAMESE_LANGUAGE);
        }

        return array_merge($result, [
            'message' => $message,
        ]);
    }

    private function getDocumentOfCandidate($type, $documentIdsOfJob)
    {
        $documents          = '';
        $hrmService         = resolve(HrmService::class);

        if (!empty($documentIdsOfJob)) {
            // Có document
            $documentsQuery   = null;
            $documentOfJob    = null;
            if ($type == AppointmentTypeEnum::TYPE_EXPECTED_INTERVIEW->value
                || $type == AppointmentTypeEnum::TYPE_INTERVIEW->value) {
                // Hẹn lịch pv
                $documentOfJob = $documentIdsOfJob->where('type', JobConfig::PREPARE_DOCUMENT_TYPE);
            } elseif (AppointmentTypeEnum::TYPE_EXPECTED_JOIN->value == $type) {
                // Nhận việc
                $documentOfJob = $documentIdsOfJob->where('type', JobConfig::REQUIRED_DOCUMENT_TYPE);
            }

            if (!empty($documentOfJob)) {
                $documentsQuery   = DocumentQueries::queryGetStationListing([
                    'limit'   => self::LIMIT_CALL_PAGINATE,
                    'ids'     => implode(',', $documentOfJob->pluck('object_id')->toArray()),
                ]);
            }

            if (!empty($documentsQuery)) {
                $documentsData = $hrmService->graphQl($documentsQuery);
                $documentsData = $documentsData->json();
                if (!empty($documentsData['data']['DocumentListing']['data'])) {
                    $documentsData = collect($documentsData['data']['DocumentListing']['data']);
                    $documentsData = $documentsData->pluck('name')->all();
                    if (count($documentsData) > 0) {
                        $documents = implode(', ', $documentsData);
                    }
                }
            }

            return $documents;
        }
    }

    public function addHrToCandidateChannel($candidateId)
    {
        $candidate = $this->candidateRepository->getCandidateById($candidateId);
        if (empty($candidate) || empty($candidate['gchat_channel_id'])) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1430,
            ];
        }

        $responseAddToGroup = GchatService::addChannelMembers($candidate['gchat_channel_id'], [Auth::id()]);
        if (empty($responseAddToGroup['success'])) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_3003,
            ];
        }

        return [
            'success' => true,
            'data'    => [
                'link' => config('gchat.domain_chat') . '/channel/internal/recently/' . $candidate['gchat_channel_id'],
            ],
        ];
    }

    public function getCandidateInfo($candidateId)
    {
        $candidate = $this->candidateRepository->getCandidate([
            'where' => [
                'id' => $candidateId,
            ],
            'select' => [
                'user_id',
                'name',
                'job_id',
                'district_register_id',
                'province_register_id',
                'source',
                'channel',
                'work_type',
                'work_shift',
                'expected_join_time',
                'device_android',
                'apply_date',
                'more_info',
            ],
        ]);

        return empty($candidate->toArray()) ? [] : CandidateInfoResource::collection($candidate)->resolve()[0];
    }

    public function createCandidateInfo($data)
    {
        $user = $this->userRepository->getByPhone($data['phone']);
        DB::beginTransaction();
        $data['created_by'] = Auth::id();
        //check ton tai user -> neu chua co thi tao
        if (!isset($user)) {
            // user dược tạo bởi Hr theo luồng web thì device_id = 0
            $data['device_id'] = 0;
            $user              = $this->userRepository->createUser($data);
            if (!isset($user)) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1408,
                ];
            }
        }

        //check da ton tai user profile nao khac co trung so cmnd/cccd chua
        if (isset($data['card_id'])) {
            $userProfile = $this->userProfileRepository->findByCardId($data['card_id']);
            if (isset($userProfile) && $userProfile->user_id != $user->id) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1411,
                ];
            }
        }

        //kiem tra user profile da ton tai hay chua
        $userProfile     = $this->userProfileRepository->findByUserId($user->id);
        $data['user_id'] = $user->id;
        // neu user profile chua co thi tao
        if (!isset($userProfile)) {
            $userProfile = $this->userProfileRepository->createUserProfile($data);
            if (!$userProfile) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1408,
                ];
            }
        }

        //neu user profile co roi thi kiem tra thay doi du lieu sau do luu thong tin moi
        else {
            if ($userProfile->fill($data)->isDirty()) {
                $userProfile = $this->userProfileRepository->updateUserProfile($userProfile);
                if (!$userProfile) {
                    DB::rollBack();

                    return [
                        'success'    => false,
                        'error_code' => AppErrorCodes::CODE_1408,
                    ];
                }
            }
        }

        //candidate chi duoc tao them khi candidate cu co status = rejected
        $candidate = $this->candidateRepository->getCandidateActiveOfUser($data['user_id']);
        if (isset($candidate)) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1410,
            ];
        }

        //neu kenh tuyen dung la noi bo thi nguon tuyen dung la user cua ghtk -> kiem tra user co ton tai khong
        if (Candidate::STATUS_EMPLOYEE == $data['source']) {
            $userGhtk = resolve(ErpUserApiService::class)->getUserInfoById($data['channel']);
            if (!isset($userGhtk)) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1412,
                ];
            }
        }

        //kiem tra job co ton tai khong
        $job = $this->jobRepository->getJobActiveById($data['job_id']);
        if (!isset($job)) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_10021,
            ];
        }

        //create candidate
        $dataMoreInfo      = $this->formatDataMoreInfo($data);
        $data['more_info'] = json_encode($dataMoreInfo);
        $candidate         = $this->candidateRepository->createCandidate($data);
        if (!$candidate) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1406,
            ];
        }
        DB::commit();
        CreateChannelRecruitmentJob::dispatch($candidate['id'], $candidate['job_id']);


        return [
            'success' => true,
        ];
    }

    public function updateCandidateInfo($data)
    {
        $candidate = $this->candidateRepository->getCandidateById($data['candidate_id']);
        if (empty($candidate)) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1400,
            ];
        }
        //kiem tra so dien thoai cua user co trung voi user khac khong
        $user = $this->userRepository->getByPhone($data['phone']);
        if (isset($user) && $user->id != $candidate->user_id) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1413,
            ];
        }

        DB::beginTransaction();
        //kiem tra thay doi cua user va cap nhat
        $user = $candidate->user;
        if ($user->fill($data)->isDirty()) {
            $result = $this->userRepository->saveUser($user);
            if (!$result) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1406,
                ];
            }
        }

        //kiem tra so cccd cap nhat co trung voi user khac khong
        if (isset($data['card_id'])) {
            $userProfile = $this->userProfileRepository->findByCardId($data['card_id']);
            if (isset($userProfile) && $userProfile->user_id != $user->id) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1411,
                ];
            }
        }

        // kiem tra thay doi cua user profile -> neu thay doi thi luu
        $userProfile     = $candidate->userProfile;
        $data['user_id'] = $user->id;
        if ($userProfile->fill($data)->isDirty()) {
            $userProfile = $this->userProfileRepository->updateUserProfile($userProfile);
            if (!$userProfile) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1408,
                ];
            }
        }

        //neu kenh tuyen dung la noi bo thi nguon tuyen dung la user cua ghtk -> kiem tra user co ton tai khong
        if (Candidate::STATUS_EMPLOYEE == $data['source']) {
            $userGhtk = resolve(ErpUserApiService::class)->getUserInfoById($data['channel']);
            if (!isset($userGhtk)) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1412,
                ];
            }
        }

        //kiem tra job co ton tai khong
        $job = $this->jobRepository->getJobActiveById($data['job_id']);
        if (!isset($job)) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_10021,
            ];
        }

        //kiem tra thay doi cua data more info
        $dataMoreInfo = $this->formatDataMoreInfo($data);
        if (json_decode($candidate->more_info, true) != $dataMoreInfo) {
            $candidate->more_info = json_encode($dataMoreInfo, true);
        }

        //kiem tra thay doi cua candidate, neu thay doi thi luu
        if ($candidate->fill($data)->isDirty()) {
            $result = $this->candidateRepository->saveCandidate($candidate);
            if (!$result) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1406,
                ];
            }
        }

        DB::commit();

        return [
            'success' => true,
        ];
    }

    public function formatDataMoreInfo($data)
    {
        $dataMoreInfo = [
            'have_experience'       => $data['have_experience'] ?? null,
            'year_experience'       => $data['year_experience'] ?? null,
            'income_last_six_month' => [
                'from' => $data['income_last_six_month']['from'] ?? null,
                'to'   => $data['income_last_six_month']['to'] ?? null,
            ],
            'company'               => $data['company'] ?? [],
            'reason_leave'          => $data['reason_leave'] ?? [],
            'reasons_choosing_ghtk' => $data['reasons_choosing_ghtk'] ?? [],
            'desired_salary'        => [
                'from' => $data['desired_salary']['from'] ?? null,
                'to'   => $data['desired_salary']['to'] ?? null,
            ],
            'stick_with_ghtk' => $data['stick_with_ghtk'] ?? null,
            'work_overtime'   => $data['work_overtime'] ?? null,
            'question'        => $data['question'] ?? null,
        ];

        return $dataMoreInfo;
    }
}
