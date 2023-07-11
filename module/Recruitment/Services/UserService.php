<?php

namespace Module\Recruitment\Services;

use App\Contracts\HrmService;
use App\Services\eKYC\eKYCService;
use App\Services\ErpUser\ErpUserApiService;
use App\Support\Constants\AppErrorCodes;
use App\Support\GstorageHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Module\Recruitment\Jobs\CreateChannelRecruitmentJob;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Models\CandidateAppointment;
use Module\Recruitment\Models\Tag;
use Module\Recruitment\Models\User;
use Module\Recruitment\Models\UserDocument;
use Module\Recruitment\Repositories\CandidateRepository;
use Module\Recruitment\Repositories\JobRepository;
use Module\Recruitment\Repositories\UserProfileRepository;
use Module\Recruitment\Repositories\UserRepository;
use Module\Recruitment\Services\Candidate\CandidateLogService;
use Module\Recruitment\Supports\Enums\CandidateBoardStatus;
use Module\Recruitment\Supports\Enums\CandidateDegree;
use Module\Recruitment\Supports\Enums\CandidateMaritalStatus;
use Module\Recruitment\Supports\Enums\CandidateStatus;
use Module\Recruitment\Supports\Enums\DocumentKey;
use Module\Recruitment\Supports\Enums\Relationship;
use Module\Recruitment\Supports\Enums\EkycStatus;

class UserService
{
    private const EKYC_STORAGE_PATH = '/public/ekyc/';
    private UserRepository $userRepository;
    private CandidateRepository $candidateRepository;
    private UserProfileRepository $userProfileRepository;
    private JobRepository $jobRepository;
    private AddressService $addressService;

    private ErpUserApiService $erpUserApiService;
    private CandidateLogService $candidateLogService;

    /**
     * SgwUserPhoneService constructor.
     */
    public function __construct(
        UserRepository $userRepository,
        CandidateRepository $candidateRepository,
        UserProfileRepository $userProfileRepository,
        AddressService $addressService,
        JobRepository $jobRepository,
        CandidateLogService $candidateLogService,
        ErpUserApiService $erpUserApiService,
    ) {
        $this->userRepository        = $userRepository;
        $this->candidateRepository   = $candidateRepository;
        $this->userProfileRepository = $userProfileRepository;
        $this->addressService        = $addressService;
        $this->jobRepository         = $jobRepository;
        $this->erpUserApiService     = $erpUserApiService;
        $this->candidateLogService   = $candidateLogService;
    }

    public function apply(array $dataApply): array
    {
        $result = [
            'success' => false,
            'data'    => [],
        ];
        $phone        = $dataApply['phone'];
        $deviceId     = $dataApply['device_id'];
        $name         = $dataApply['name'];
        $jobId        = $dataApply['job_id'];
        $provinceId   = $dataApply['province_id'];
        $districtId   = $dataApply['district_id'];
        $isCreateByHr = false;
        //Check device_id và phone tồn tai hay chua
        $existUser = $this->userRepository->getUnique($deviceId, $phone);
        if ($existUser && User::STATUS_ACTIVE->value != $existUser->status) {
            $result['errorCode'] = AppErrorCodes::CODE_1110;

            return $result;
        }

        // Check xem user login lần đầu sau khi HR tạo tài khoản ứng viên
        if (!$existUser) {
            $existUser = $this->userRepository->getUserCreatedByHR($phone);
            if ($existUser) {
                $isCreateByHr = true;
            }
        }

        $job = $this->jobRepository->findOne($jobId);
        if (!$job) {
            $result['errorCode'] = AppErrorCodes::CODE_10021;

            return $result;
        }

        //Check trùng thông tin ứng tuyển cũ thì login lại
        $candidateInfo = $existUser ? $this->candidateRepository->getCurrentCandidateByUserId($existUser->id) : null;
        if ($candidateInfo
            && $candidateInfo->province_register_id == $provinceId && $candidateInfo->district_register_id == $districtId
            && $candidateInfo->job_id == $jobId && mb_strtolower($candidateInfo->name) == mb_strtolower(trim($name))
        ) {
            if ($isCreateByHr) {
                // Login lầu đầu = tài khoản HR tạo thì cập nhật lại device_id = device_id mới của ứng viên
                $updateUser = $this->userRepository->update($existUser->id, [
                    'device_id'  => $deviceId,
                    'updated_by' => 0,
                ]);
                if (!$updateUser) {
                    $result['errorCode'] = AppErrorCodes::CODE_10020;

                    return $result;
                }
            }
            $result['success'] = true;
            $token             = $existUser->createToken('recruitment')->plainTextToken;
            $result['data']    = [
                'user'  => $existUser,
                'token' => $token,
            ];

            return $result;
        }

        // Check nếu user có candidate chưa bị từ chối mà ứng tuyển lại vị trí khác thì báo lỗi
        if ($candidateInfo && $candidateInfo->status != CandidateStatus::REJECTED->value && (
            $candidateInfo->province_register_id != $provinceId || $candidateInfo->district_register_id != $districtId
            || $candidateInfo->job_id != $jobId || mb_strtolower($candidateInfo->name) != mb_strtolower(trim($name))
        )
        ) {
            $result['errorCode'] = AppErrorCodes::CODE_10001;

            return $result;
        }
        // validate địa chỉ ứng tuyển
        if (!$this->validateApplyAddress($jobId, $provinceId, $districtId)) {
            $result['errorCode'] = AppErrorCodes::CODE_10018;

            return $result;
        }

        // Check số điện thoại trùng với nhân viên GHTK đang làm việc
        $hrmService  = resolve(HrmService::class);
        $resultGetMp = $hrmService->getMasterProfileByPhone($phone);
        if ($resultGetMp && isset($resultGetMp['success']) && !empty($resultGetMp['data'])) {
            $result['errorCode'] = AppErrorCodes::CODE_10017;

            return $result;
        }

        DB::beginTransaction();
        if (!$existUser) {
            $dataApply['created_by'] = 0;
            $user                    = $this->userRepository->create($dataApply);
        } else {
            $user = $existUser;
        }
        $newCandidate = $this->candidateRepository->create([
            'user_id'              => $user->id,
            'name'                 => $name,
            'job_id'               => $jobId,
            'district_register_id' => $districtId,
            'province_register_id' => $provinceId,
            'source'               => Candidate::SOURCE_APP_GHTK_CO,
            'channel'              => Candidate::CHANNEL_APP_GHTK_CO,
            'apply_date'           => date('Y-m-d'),
            'created_by'           => 0,
        ]);
        if ($newCandidate && $user) {
            $saveLogCandidate = $this->candidateLogService->addLogCreateCandidate($newCandidate);
            if (!$saveLogCandidate) {
                DB::rollBack();
                $result['errorCode'] = AppErrorCodes::CODE_1403;

                return $result;
            }

            DB::commit();
            $result['success'] = true;
            $token             = $user->createToken('recruitment')->plainTextToken;
            $result['data']    = [
                'user'  => $user,
                'token' => $token,
            ];

            // Tạo channel chat cho ứng viên
            CreateChannelRecruitmentJob::dispatch($newCandidate['id'], $newCandidate['job_id']);
        } else {
            DB::rollBack();
        }

        return $result;
    }

    /**
     * Validate địa chỉ ứng tuyển có thuộc config hay không.
     *
     * @return bool
     */
    public function validateApplyAddress($jobId, $provinceId, $districtId)
    {
        $jobService = resolve(JobService::class);
        $jobConfig  = $jobService->getJobConfigByGroup($jobId);

        if (empty($jobConfig) || empty($jobConfig['address'])) {
            return true;
        }
        if (!empty($jobConfig['address']['province']) && !in_array($provinceId, $jobConfig['address']['province'])) {
            return false;
        }
        if (!empty($jobConfig['address']['district']) && !in_array($districtId, $jobConfig['address']['district'])) {
            return false;
        }

        return true;
    }

    public function getBaseUserInfo($userId)
    {
        $user      = $this->userRepository->find($userId);
        $candidate = $this->candidateRepository->getCurrentCandidateByUserId($userId);

        return [
            'id'    => $user->id,
            'name'  => $candidate->name,
            'phone' => $user->phone,
        ];
    }

    public function getDetailInfo(int $userId)
    {
        $addressService     = resolve(AddressService::class);
        $user               = $this->userRepository->find($userId);
        $currCandidate      = $user->candidates()->orderBy('id', 'desc')->first();
        $profile            = $user->profile;
        $job                = $currCandidate->job;
        $documents          = $user->documents;
        $detailAppointments = [];
        $appointments       = $currCandidate->appointments()->with('interviewers')->get();
        foreach ($appointments as $appointment) {
            $row                  = $appointment->toArray();
            $detailAppointments[] = $row;
        }
        $result = [
            'job'       => $job?->only(['id', 'name', 'short_desc', 'description']),
            'candidate' => $currCandidate->only([
                'name', 'status', 'status_name', 'district_register_id', 'province_register_id',
                'reject_reason', 'gchat_channel_id',
            ]),
            'profile'      => $profile?->only([
                'email', 'marital_status', 'gender', 'birthday', 'ekyc_id', 'ekyc_status',
                'avatar', 'nationality', 'ethnic', 'degree',
                'native_country_province', 'native_country_district', 'native_country_sub_district',
                'resident_address_province', 'resident_address_district', 'resident_address_sub_district',
                'resident_address_detail', 'current_address_province', 'current_address_district',
                'current_address_sub_district', 'current_address_detail',
            ]),
            'documents'    => $documents->toArray(),
            'appointments' => $detailAppointments,
            'guardian'     => $user->guardian?->only([
                'relation', 'fullname', 'birthday', 'gender',
                'nationality', 'ethnic', 'personal_id', 'authentic_place', 'phone', 'grant_place', 'grant_date',
                'resident_address_province', 'resident_address_district', 'resident_address_sub_district',
                'resident_address_detail', 'current_address_province', 'current_address_district',
                'current_address_sub_district', 'current_address_detail',
            ]),
            'vehicleRcInfo' => $user->vehicleInfo?->only(['head_license_plate', 'tail_license_plate']),
        ];

        // Get detail address
        if (!empty($result['profile'])) {
            $result['profile']['native_country_province_name'] = $addressService->getProvinceInfoById($result['profile']['native_country_province'])['name'] ?? null;
            $result['profile']['native_country_district_name'] = $addressService->getDistrictInfoById(
                $result['profile']['native_country_district'],
                $result['profile']['native_country_province']
            )['name'] ?? null;
            $result['profile']['native_country_sub_district_name'] = $addressService->getSubDistrictInfoById(
                $result['profile']['native_country_sub_district'],
                $result['profile']['native_country_district']
            )['name'] ?? null;

            $result['profile']['resident_address_province_name'] = $addressService->getProvinceInfoById($result['profile']['resident_address_province'])['name'] ?? null;
            $result['profile']['resident_address_district_name'] = $addressService->getDistrictInfoById(
                $result['profile']['resident_address_district'],
                $result['profile']['resident_address_province']
            )['name'] ?? null;
            $result['profile']['resident_address_sub_district_name'] = $addressService->getSubDistrictInfoById(
                $result['profile']['resident_address_sub_district'],
                $result['profile']['resident_address_district']
            )['name'] ?? null;

            $result['profile']['current_address_province_name'] = $addressService->getProvinceInfoById($result['profile']['current_address_province'])['name'] ?? null;
            $result['profile']['current_address_district_name'] = $addressService->getDistrictInfoById(
                $result['profile']['current_address_district'],
                $result['profile']['current_address_province']
            )['name'] ?? null;
            $result['profile']['current_address_sub_district_name'] = $addressService->getSubDistrictInfoById(
                $result['profile']['current_address_sub_district'],
                $result['profile']['current_address_district']
            )['name'] ?? null;
        }
        if (!empty($result['guardian'])) {
            $result['guardian']['relation_name']                  = Relationship::from($result['guardian']['relation'])->label();
            $result['guardian']['resident_address_province_name'] = $addressService->getProvinceInfoById($result['guardian']['resident_address_province'])['name'] ?? null;
            $result['guardian']['resident_address_district_name'] = $addressService->getDistrictInfoById(
                $result['guardian']['resident_address_district'],
                $result['guardian']['resident_address_province']
            )['name'] ?? null;
            $result['guardian']['resident_address_sub_district_name'] = $addressService->getSubDistrictInfoById(
                $result['guardian']['resident_address_sub_district'],
                $result['guardian']['resident_address_district']
            )['name'] ?? null;

            $result['guardian']['current_address_province_name'] = $addressService->getProvinceInfoById($result['guardian']['current_address_province'])['name'] ?? null;
            $result['guardian']['current_address_district_name'] = $addressService->getDistrictInfoById(
                $result['guardian']['current_address_district'],
                $result['guardian']['current_address_province']
            )['name'] ?? null;
            $result['guardian']['current_address_sub_district_name'] = $addressService->getSubDistrictInfoById(
                $result['guardian']['current_address_sub_district'],
                $result['guardian']['current_address_district']
            )['name'] ?? null;
        }

        $result['candidate']['status_name']          = CandidateStatus::from($result['candidate']['status'])->label();
        $result['candidate']['phone']                = $user->phone;
        $result['candidate']['address_apply_detail'] = $this->addressService->getDetailAddress($currCandidate->province_register_id, $currCandidate->district_register_id);
        if (!empty($result['profile']) && !empty($result['profile']['avatar'])) {
            $result['profile']['avatar'] = get_full_url($result['profile']['avatar']);
        }
        if ($result['appointments'] && count($result['appointments']) > 0) {
            foreach ($result['appointments'] as &$appointment) {
                $appointment['type_name'] = CandidateAppointment::getTypeName($appointment['type']);
                $appointment['station']   = [
                    'id' => $appointment['station_id'] ?? null,
                ];
                if ($appointment['station_id']) {
                    $station                           = $this->addressService->getStationById($appointment['station_id']);
                    $appointment['station']['name']    = $station['name'] ?? null;
                    $appointment['station']['address'] = $station['address'] ?? null;
                }
                unset($appointment['station_id']);

                // bổ sung thông tin người phỏng vấn
                $interviewers    = $appointment['interviewers'] ?? null;
                $interviewerData = [];
                if ($interviewers && count($interviewers) > 0) {
                    foreach ($interviewers as $interviewer) {
                        $userGhtkInfo = !empty($interviewer) ? $this->erpUserApiService->getUserInfoById($interviewer['ghtk_user_id']) : null;
                        if ($userGhtkInfo) {
                            $interviewerData[] = [
                                'fullname'      => $userGhtkInfo['fullname'] ?? null,
                                'position_name' => $userGhtkInfo['position']['position_name'] ?? null,
                            ];
                        }
                    }
                    $appointment['interviewers'] = $interviewerData;
                }
            }
        }
        if ($result['documents'] && count($result['documents']) > 0) {
            foreach ($result['documents'] as &$document) {
                $document['url'] = !empty($document['file_path']) ? get_full_url($document['file_path']) : null;
            }
        }
        $result['status_board'] = $this->getStatusBoard($result, $currCandidate);

        return $result;
    }

    public function getStatusBoard(array $detailInfo, Candidate $currCandidate): array
    {
        $statusBoardKeys = [
            'mo_ta_cong_viec',
            'lich_phong_van',
            'ket_qua',
            'hoan_thien_ho_so',
            'thong_tin_chung',
            'documents',
            'xac_thuc_nhan_vien',
        ];
        $statusBoard = [];
        foreach ($statusBoardKeys as $key) {
            if ('documents' === $key) {
                $statusBoard[$key] = [];
                continue;
            }
            $statusBoard[$key] = CandidateBoardStatus::NOT_HAVE->value;
        }
        $statusBoard['hoan_thien_ho_so'] = CandidateBoardStatus::NOT_COMPLETED->value;

        if ($detailInfo['candidate']['status'] === CandidateStatus::REJECTED->value) {
            $tagNotInterview = $currCandidate->tagsId()->where('tag_id', Tag::TAG_ID_KHONG_DEN_PHONG_VAN)->first();
            if ($tagNotInterview) {
                $statusBoard['lich_phong_van'] = CandidateBoardStatus::DONT_INTERVIEWED->value;
            }
            $statusBoard['ket_qua'] = CandidateBoardStatus::REJECTED->value;
        } elseif ($detailInfo['candidate']['status'] === CandidateStatus::EXPECT_JOIN->value) {
            $statusBoard['lich_phong_van'] = CandidateBoardStatus::INTERVIEWED->value;
            $statusBoard['ket_qua']        = CandidateBoardStatus::ADMITTED->value;
        } else {
            if (!empty($detailInfo['appointments'])) {
                $hasInterView = array_filter($detailInfo['appointments'], function ($item) {
                    return CandidateAppointment::EXPECTED_INTERVIEW_TYPE === $item['type'];
                });
                if ($hasInterView) {
                    $statusBoard['lich_phong_van'] = CandidateBoardStatus::SCHEDULED->value;
                }
            }
        }

        $statusBoard['thong_tin_chung'] = !empty($detailInfo['profile']['marital_status'])
            ? CandidateBoardStatus::HAVE->value : CandidateBoardStatus::NOT_HAVE->value;
        $statusBoard['xac_thuc_nhan_vien'] = !empty($detailInfo['profile']['ekyc_id'])
            && in_array($detailInfo['profile']['ekyc_status'], [EkycStatus::CONFIRM_PENDING->value, EkycStatus::CONFIRM_MATCHED->value])
            ? CandidateBoardStatus::HAVE->value : CandidateBoardStatus::NOT_HAVE->value;

        $jobService = resolve(JobService::class);
        $jobConfig  = $jobService->getJobConfigByGroupWithDetailInfo($detailInfo['job']['id']);

        if ($jobConfig && !empty($jobConfig['required-document'])) {
            foreach ($jobConfig['required-document'] as $item) {
                $statusBoard['documents'][$item['id']] = [
                    'document_id'   => $item['id'],
                    'document_name' => $item['name'],
                    'status'        => [
                        'value' => CandidateBoardStatus::NOT_HAVE->value,
                        'label' => CandidateBoardStatus::from(CandidateBoardStatus::NOT_HAVE->value)->label(),
                    ],
                ];
            }

            if (!empty($detailInfo['documents'])) {
                $documentIds = [];
                foreach ($detailInfo['documents'] as $document) {
                    $documentIds[] = $document['document_id'];
                    if (isset($statusBoard['documents'][$document['document_id']])) {
                        $statusBoard['documents'][$document['document_id']]['status'] = [
                            'value' => CandidateBoardStatus::HAVE->value,
                            'label' => CandidateBoardStatus::from(CandidateBoardStatus::HAVE->value)->label(),
                        ];
                    }
                }

                // Check trạng thái hoàn thiện hồ sơ
                $requiredDocumentIds = array_map(function ($item) {
                    return $item['id'];
                }, $jobConfig['required-document']);

                if (0 === count(array_diff($requiredDocumentIds, $documentIds))) {
                    $statusBoard['hoan_thien_ho_so'] = CandidateBoardStatus::COMPLETED->value;
                }
            }
        }

        foreach ($statusBoard as $key => $value) {
            if ('documents' === $key) {
                continue;
            }
            $statusBoard[$key] = [
                'value' => $value,
                'label' => CandidateBoardStatus::from($value)->label(),
            ];
        }
        $statusBoard['documents'] = array_values($statusBoard['documents']);

        return $statusBoard;
    }

    public function getListDegree(): array
    {
        $list = array_map(function (CandidateDegree $item) {
            return [
                'value' => $item->value,
                'name'  => $item->label(),
            ];
        }, CandidateDegree::cases());

        return array_values($list);
    }

    public function getListMarital(): array
    {
        $list = array_map(function (CandidateMaritalStatus $item) {
            return [
                'value' => $item->value,
                'name'  => $item->label(),
            ];
        }, CandidateMaritalStatus::cases());

        return array_values($list);
    }

    public function updateUserProfile(array $dataUpdate): array
    {
        $result = [
            'success' => false,
            'data'    => [],
        ];

        $userId        = Auth::user()->id;
        $updateProfile = $this->userProfileRepository->createOrUpdate($dataUpdate, $userId);
        if ($updateProfile) {
            $result['success'] = true;
        }

        return $result;
    }

    public function uploadIdentifyImage($request)
    {
        $result = [
            'success'   => false,
            'data'      => [],
            'errorCode' => AppErrorCodes::CODE_2326,
            'message'   => null,
        ];
        $listFiles = [
            'front' => $request['front'],
            'back'  => $request['back'],
        ];
        $imageUploaded = $this->uploadListFileEkyc($listFiles);
        if (empty($imageUploaded)) {
            $result['errorCode'] = AppErrorCodes::CODE_10010;

            return $result;
        }

        $ekycService = resolve(eKYCService::class);
        $resultEkyc  = $ekycService->createEkycProfile(Auth::user()->phone, $imageUploaded['front']['url'], $imageUploaded['back']['url']);
        if (!$resultEkyc || !$resultEkyc->json('success')) {
            if ($resultEkyc && !empty($resultEkyc->json('message'))) {
                $result['message'] = $resultEkyc->json('message');
            }

            return $result;
        }
        $ekycStatus       = $resultEkyc->json('data')['status'];
        $ekycId           = $resultEkyc->json('data')['ekyc_id'];
        $existEkycProfile = $this->userProfileRepository->findActiveEkycId($ekycId);
        if ($existEkycProfile) {
            if ($existEkycProfile->user_id === Auth::id()) {
                $result['errorCode'] = AppErrorCodes::CODE_10014;
            } else {
                $result['errorCode'] = AppErrorCodes::CODE_10015;
            }

            return $result;
        }

        DB::beginTransaction();
        // Check ekyc và update vào bảng user_profiles
        $userId     = Auth::user()->id;
        $dataUpdate = [
            'ekyc_id'     => $ekycId,
            'ekyc_status' => $ekycStatus,
        ];
        $updated = $this->userProfileRepository->createOrUpdate($dataUpdate, $userId);
        if (!$updated) {
            DB::rollBack();
            $result['errorCode'] = AppErrorCodes::CODE_10012;

            return $result;
        }

        // Update vào bảng user_documents
        $listPathImages = array_map(function ($item) {
            return $item['path'];
        }, $imageUploaded);
        $userDocumentService = resolve(UserDocumentService::class);
        $resultUpload        = $userDocumentService->updateUserDocument(
            $listPathImages,
            DocumentKey::from(DocumentKey::ID_CARD->value)->documentId(),
            uniqid(),
            Auth::id(),
            Auth::id()
        );
        if (!$resultUpload['success']) {
            DB::rollBack();
            $result['errorCode'] = AppErrorCodes::CODE_10022;

            return $result;
        }

        DB::commit();
        $result['success'] = true;

        return $result;
    }

    public function uploadEkycFile($file, $type, $isPrivate = true): ?array
    {
        Storage::makeDirectory(self::EKYC_STORAGE_PATH);
        $uploadService = resolve(GstorageHelper::class);

        $fileName = time() . rand() . $type . '.' . $file->getClientOriginalExtension();
        // move the file to desired folder
        $fullPath = storage_path('app') . self::EKYC_STORAGE_PATH . $fileName;
        $file->move(storage_path('app') .self::EKYC_STORAGE_PATH, $fileName);
        $convertFile  = GstorageHelper::pathToUploadedFile($fullPath);
        $expireMs     = $isPrivate ? config('storage.expire_ms') : null;
        $uploadedFile = $uploadService->uploadSingle($convertFile, $fileName, $expireMs);
        unlink($fullPath);
        if (!empty($uploadedFile['data'][0]['url'])) {
            return [
                'path' => $uploadedFile['data'][0]['path'],
                'url'  => $uploadedFile['data'][0]['url'],
                'type' => $type,
            ];
        }
        logger()->error(self::class  . ':' . __LINE__ . ':' . $uploadedFile['message']);

        return null;
    }

    public function uploadListFileEkyc($listFiles, $isPrivate = true)
    {
        $imageUploaded = [];
        foreach ($listFiles as $type => $file) {
            $resultUpload        = $this->uploadEkycFile($file, $type, $isPrivate);
            if (empty($resultUpload)) {
                return false;
            }
            $imageUploaded[$type] = $resultUpload;
        }

        return $imageUploaded;
    }

    public function uploadFaceLivenessImage($request)
    {
        $result = [
            'success'   => false,
            'data'      => [],
            'errorCode' => AppErrorCodes::CODE_2326,
            'message'   => null,
        ];
        $profile = $this->userProfileRepository->findByUserId(Auth::user()->id);
        if (!$profile || empty($profile->ekyc_id)) {
            $result['errorCode'] = AppErrorCodes::CODE_10013;

            return $result;
        }
        $listFiles = [
            'left_face'   => $request['left_face'],
            'front_face'  => $request['front_face'],
            'right_face'  => $request['right_face'],
        ];
        $imageUploaded = $this->uploadListFileEkyc($listFiles, false);
        if (empty($imageUploaded)) {
            $result['errorCode'] = AppErrorCodes::CODE_10010;

            return $result;
        }

        $ekycService = resolve(eKYCService::class);
        $ekycImages  = array_map(function ($item) {
            return [
                'image_url' => $item['url'],
                'type'      => $item['type'],
            ];
        }, $imageUploaded);
        $resultEkyc  = $ekycService->sendFaceLiveness(Auth::user()->id, $profile->ekyc_id, array_values($ekycImages));
        if (!$resultEkyc || !$resultEkyc->json('success')) {
            if ($resultEkyc && !empty($resultEkyc->json('message'))) {
                $result['message'] = $resultEkyc->json('message');
            }

            return $result;
        }

        $dataUpdate = [
            'avatar'     => $imageUploaded['front_face']['path'] ?? null,
            'updated_by' => 0,
        ];
        $updated = $this->userProfileRepository->update($dataUpdate, $profile->id);
        if (!$updated) {
            $result['errorCode'] = AppErrorCodes::CODE_10012;

            return $result;
        }

        $result['success'] = true;
        $result['data']    = $resultEkyc->json('data');

        return $result;
    }

    public function uploadAvatar($file)
    {
        $result = [
            'success'   => false,
            'data'      => [],
            'errorCode' => AppErrorCodes::CODE_10016,
            'message'   => null,
        ];

        $userDocumentService = resolve(UserDocumentService::class);
        $resultUpload        = $userDocumentService->uploadFiles([$file]);

        if (!$resultUpload['success']) {
            return $result;
        }

        $dataUpdate = [
            'avatar'     => $resultUpload['data'][0]['path'] ?? null,
            'updated_by' => 0,
        ];
        $updated = $this->userProfileRepository->createOrUpdate($dataUpdate, Auth::id());
        if (!$updated) {
            $result['errorCode'] = AppErrorCodes::CODE_10012;

            return $result;
        }

        $result['success'] = true;
        $result['data']    = [
            'avatar' => $resultUpload['data'][0]['url'],
        ];

        return $result;
    }

    public function confirmCardData($requestData)
    {
        $result = [
            'success'   => false,
            'data'      => [],
            'errorCode' => AppErrorCodes::CODE_2326,
            'message'   => null,
        ];
        $profile = $this->userProfileRepository->findByUserId(Auth::user()->id);
        if (!$profile || empty($profile->ekyc_id)) {
            $result['errorCode'] = AppErrorCodes::CODE_10013;

            return $result;
        }
        $cardData = [
            'id'           => $requestData['card_id'],
            'name'         => $requestData['name'],
            'address'      => $requestData['address'],
            'dob'          => date('d/m/Y', strtotime($requestData['dob'])),
            'expired_date' => !empty($requestData['expired_date']) ? date('d/m/Y', strtotime($requestData['expired_date'])) : null,
            'hometown'     => $requestData['hometown'],
            'nationality'  => !empty($requestData['nationality']) ? $requestData['nationality'] : 'Vietnam',
            'gender'       => $requestData['gender'],
            'source'       => $requestData['source'],
            'date'         => date('d/m/Y', strtotime($requestData['date'])),
        ];
        if (empty($cardData['expired_date'])) {
            unset($cardData['expired_date']);
        }

        $ekycService = resolve(eKYCService::class);
        $resultEkyc  = $ekycService->confirmCardData($profile->ekyc_id, $cardData);
        if (!$resultEkyc || !$resultEkyc->json('success')) {
            if ($resultEkyc && !empty($resultEkyc->json('message'))) {
                $result['message'] = $resultEkyc->json('message');
            }

            return $result;
        }

        $dataUpdate = [
            'ekyc_status' => $resultEkyc->json('data')['status'] ?? null,
            'updated_by'  => 0,
        ];
        $updated = $this->userProfileRepository->update($dataUpdate, $profile->id);
        if (!$updated) {
            $result['errorCode'] = AppErrorCodes::CODE_10012;

            return $result;
        }

        $result['success'] = true;

        return $result;
    }

    public function getCardDataInfo($userId)
    {
        $result = [
            'success'   => false,
            'data'      => [],
            'errorCode' => AppErrorCodes::CODE_2326,
            'message'   => null,
        ];
        $profile = $this->userProfileRepository->findByUserId($userId);
        if (!$profile || empty($profile->ekyc_id)) {
            $result['errorCode'] = AppErrorCodes::CODE_10013;

            return $result;
        }
        $ekycService = resolve(eKYCService::class);
        $resultEkyc  = $ekycService->getEkycProfile($profile->ekyc_id);
        if (!$resultEkyc || !$resultEkyc->json('success')) {
            if ($resultEkyc && !empty($resultEkyc->json('message'))) {
                $result['message'] = $resultEkyc->json('message');
            }

            return $result;
        }

        $result['success'] = true;
        $result['data']    = [
            'ekyc_id'   => $resultEkyc->json('data')['ekyc_id'] ?? null,
            'status'    => $resultEkyc->json('data')['status'] ?? null,
            'card_type' => $resultEkyc->json('data')['card_type'] ?? null,
            'card_data' => $resultEkyc->json('data')['card_data'] ?? null,
        ];

        return $result;
    }

    /**
     * @return true[]
     */
    public function uploadDocuments($data, $userId, $uploadBy)
    {
        $userDocumentService = resolve(UserDocumentService::class);
        $requestId           = uniqid();

        foreach (DocumentKey::cases() as $case) {
            if (empty($data[$case->value])) {
                continue;
            }
            if (in_array($case->documentId(), UserDocument::DOCUMENT_NOT_UPLOAD)) {
                continue;
            }

            $resultUpload = $userDocumentService->updateUserDocument(
                $data[$case->value],
                $case->documentId(),
                $requestId,
                $userId,
                $uploadBy
            );

            if (DocumentKey::GUARANTEE_COMMITMENT->value == $case->value) {
                $userGuardianService = resolve(UserGuardianService::class);
                $userGuardianService->updateOrCreateGuardian($data, $userId, $uploadBy);
            }

            if (DocumentKey::VEHICLE_REGISTRATION_CERTIFICATE->value == $case->value) {
                $vehicleInformationService = resolve(VehicleInformationService::class);
                $vehicleInformationService->updateOrCreateVehicleInfo($data, $userId, $uploadBy);
            }
        }

        return [
            'success' => true,
        ];
    }
}
