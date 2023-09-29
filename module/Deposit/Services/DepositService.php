<?php

namespace Module\Deposit\Services;

use App\Models\Erp\ErpDocument;
use App\Models\Erp\ErpMasterProfile;
use App\Models\Erp\ErpPauseWorkHistory;
use App\Models\Erp\ErpUser;
use App\Services\EWallet\EWalletService;
use App\Services\HRM\HrmService;
use App\Support\Constants\AppErrorCodes;
use App\Support\Enums\ErpUserGroups;
use App\Support\GraphqlQueries\ProfileDocumentAndPauseWorkQueries;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Module\Deposit\Jobs\MigrateDataDepositHistoryJob;
use Module\Deposit\Jobs\MigrateDataDepositJob;
use Module\Deposit\Jobs\MigrateDataDepositRefundJob;
use Module\Deposit\Jobs\UpdateDataDepositHrmJob;
use Module\Deposit\Jobs\UpdateStatusOnBoardHrmJob;
use Module\Deposit\Models\Deposit;
use Module\Deposit\Models\DepositHistory;
use Module\Deposit\Repositories\DepositConfigRepository;
use Module\Deposit\Repositories\DepositHistoryInfoRepository;
use Module\Deposit\Repositories\DepositHistoryRepository;
use Module\Deposit\Repositories\DepositRefundRepository;
use Module\Deposit\Repositories\DepositRepository;
use Module\Deposit\Repositories\QRBankRequestRepository;
use Module\Deposit\Supports\GraphqlQueries\DepositHistoryQueries;
use Module\Deposit\Supports\GraphqlQueries\DepositQueries;
use Module\Deposit\Supports\GraphqlQueries\DepositRefundQueries;

class DepositService
{
    protected $depositHistoryInfoRepository;
    protected $qrBankRequestRepository;
    protected $depositRepository;
    protected $depositHistoryRepository;
    protected $depositRefundRepository;
    protected $depositConfigRepository;

    private const LIMIT = 5000;

    public function __construct(
        DepositHistoryInfoRepository $depositHistoryInfoRepository,
        QRBankRequestRepository $qrBankRequestRepository,
        DepositRepository $depositRepository,
        DepositHistoryRepository $depositHistoryRepository,
        DepositRefundRepository $depositRefundRepository,
        DepositConfigRepository $depositConfigRepository
    ) {
        $this->depositHistoryInfoRepository = $depositHistoryInfoRepository;
        $this->qrBankRequestRepository = $qrBankRequestRepository;
        $this->depositRepository = $depositRepository;
        $this->depositHistoryRepository = $depositHistoryRepository;
        $this->depositRefundRepository = $depositRefundRepository;
        $this->depositConfigRepository = $depositConfigRepository;
    }

    public function paymentViaQR($data)
    {
        // Validate ref_bank_id
        $existRefBankId = $this->depositHistoryInfoRepository->getByRefBankId($data['ref_bank_id']);
        if ($existRefBankId) {
            return [
                'success' => true,
                'data'    => [
                    'deposit_history_id' => $existRefBankId->deposit_history_id,
                ],
            ];
        }
        $info = $this->depositHistoryInfoRepository->create([
            'ref_bank_id'    => $data['ref_bank_id'],
            'request_header' => $data['request_header'],
            'request_body'   => $data['request_body'],
        ]);
        // Call sang HRM lưu thông tin
        $hrmService = resolve(HrmService::class);
        $res        = $hrmService->createDepositHistory([
            ...$data,
            'type'           => DepositHistory::TYPE_PAY_DEPOSIT,
            'status'         => DepositHistory::STATUS_ACCOUNTANT_CONFIRM,
            'payment_method' => DepositHistory::PAYMENT_VIA_QR,
        ]);
        if ($res['success']) {
            $this->depositHistoryInfoRepository->update($info, ['deposit_history_id' => $res['data']['id']]);

            return [
                'success' => true,
                'data'    => [
                    'deposit_history_id' => $res['data']['id'],
                ],
            ];
        }

        return $res;
    }

    public function generateQr()
    {
        // Get info deposit
        $hrmService  = resolve(HrmService::class);
        $depositInfo = $hrmService->getInfoDepositByUser(['user_id' => Auth::id()]);
        if ($depositInfo['success']) {
            // Gen request_id
            $id     = Str::uuid();
            $amount = $depositInfo['data']['receivables_at_work'] - $depositInfo['data']['total_deposited_money'];
            if ($amount <= 0) {
                return [
                    'success'   => false,
                    'error'     => true,
                    'errorCode' => AppErrorCodes::CODE_4001,
                ];
            }
            $data = [
                'codId'       => $depositInfo['data']['user_id'],
                'amount'      => $amount,
                'bankCode'    => 'tcb', // mặc định tcb
                'requestId'   => $id,
                'codName'     => $depositInfo['data']['fullname'],
                'username'    => $depositInfo['data']['username'],
                'stationName' => $depositInfo['data']['station_name'],
                'stationCode' => $depositInfo['data']['station_id'],
                'position'    => 'COD', // fix cứng
            ];
            // Lưu lại request
            $this->qrBankRequestRepository->create([
                'request_id'   => $id,
                'request_body' => json_encode($data),
            ]);
            // gen QR
            $eWalletService = resolve(EWalletService::class);
            $res            = $eWalletService->generateQR($data);
            if ($res && $res['success']) {
                return [
                    'success' => true,
                    'data'    => [
                        'bank' => [
                            'account_holder' => $res['data']['bankAccName'],
                            'account_number' => $res['data']['bankAccNo'],
                            'bank'           => $res['data']['bankName'],
                            'logo'           => $res['data']['logo'],
                        ],
                        'qr_code' => $res['data']['qrData'],
                    ],
                ];
            }

            return [
                'success'   => false,
                'error'     => true,
                'errorCode' => AppErrorCodes::CODE_4002,
            ];
        }

        return $depositInfo;
    }

    public function handleMigrateDataDeposit()
    {
        try {
            $response = HrmService::graphQl(DepositQueries::DepositListing(['limit' => 1]));
            $total = $response['data']['DepositListing']['total'];

            $limit = self::LIMIT; // Lấy 1 lần 5k bản ghi
            $totalPage = round($total / $limit) + 1;
            for($i = 1; $i<= $totalPage; $i++)
            {
                MigrateDataDepositJob::dispatch([
                    'page' => $i,
                    'limit' => $limit
                ]);
            }

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Throwable $e) {
            report($e);

            return [
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_1000
            ];
        }
    }

    public function handleMigrateDataDepositHistory()
    {
        try {
            $response = HrmService::graphQl(DepositHistoryQueries::DepositHistoryListing(['limit' => 1]));
            $total = $response['data']['DepositHistoryListing']['total'];
            $limit = self::LIMIT; // Lấy 1 lần 5k bản ghi
            $totalPage = round($total / $limit) + 1;
            for($i = 1; $i<= $totalPage; $i++)
            {
                MigrateDataDepositHistoryJob::dispatch([
                    'page' => $i,
                    'limit' => $limit
                ]);
            }

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Throwable $e) {
            report($e);

            return [
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_1000
            ];
        }
    }

    public function handleMigrateDataDepositRefund()
    {
        try {
            $response = HrmService::graphQl(DepositRefundQueries::DepositRefundListing(['limit' => 1]));
            $total = $response['data']['DepositRefundListing']['total'];
            $limit = self::LIMIT; // Lấy 1 lần 5k bản ghi
            $totalPage = round($total / $limit) + 1;
            for($i = 1; $i<= $totalPage; $i++)
            {
                MigrateDataDepositRefundJob::dispatch([
                    'page' => $i,
                    'limit' => $limit
                ]);
            }

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Throwable $e) {
            report($e);

            return [
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_1000
            ];
        }
    }

    public function migrateDataDeposit($page, $limit)
    {
        try {
            DB::beginTransaction();

            $response = HrmService::graphQl(DepositQueries::DepositListing(['page' => $page, 'limit' => $limit]));
            $deposits = $response['data']['DepositListing']['data'];
            $depositIds = Arr::pluck($response['data']['DepositListing']['data'], 'id');
            $depositExists = $this->depositRepository->getByIds($depositIds)->pluck('id')->toArray();
            // Bản ghi chưa tồn tại
            $notExist = collect($deposits)->whereNotIn('id', $depositExists)->whereNotNull('master_profile_id');
            $dataCreate = [];
            foreach ($notExist as $item) {
                $dataCreate[] = [
                    'id' => $item['id'],
                    'master_profile_id' => $item['master_profile_id'],
                    'user_id' => $item['user_id'],
                    'state' => $item['state'],
                    'payment_money' => $item['payment_money'],
                    'receivables_at_work' => $item['receivables_at_work'],
                    'status' => $item['status'],
                    'note' => $item['note'],
                    'created_by' => $item['created_by'],
                    'modified_by' => $item['modified_by'],
                    'created' => $item['created'],
                    'modified' => $item['modified'],
                ];
            }
            foreach (array_chunk($dataCreate,1000) as $data)
            {
                $this->depositRepository->insert($data);
            }

            DB::commit();

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return [
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_1000
            ];
        }
    }

    public function migrateDataDepositHistory($page, $limit)
    {
        try {
            DB::beginTransaction();

            $response = HrmService::graphQl(DepositHistoryQueries::DepositHistoryListing(['page' => $page, 'limit' => $limit]));
            $depositHistories = $response['data']['DepositHistoryListing']['data'];
            $depositHistoryIds = Arr::pluck($response['data']['DepositHistoryListing']['data'], 'id');
            $depositHistoriesExists = $this->depositHistoryRepository->getByIds($depositHistoryIds)->pluck('id')->toArray();
            $notExists = collect($depositHistories)->whereNotIn('id', $depositHistoriesExists)->whereNotNull('sgw_deposit_id');
            $dataCreate = [];
            foreach ($notExists as $item) {
                $dataCreate[] = [
                    'id' => $item['id'],
                    'deposit_id' => $item['sgw_deposit_id'],
                    'deposited_money' => $item['deposited_money'],
                    'date' => $item['date_time'],
                    'payment_method' => $item['payment_method'],
                    'file' => $item['file'],
                    'type' => $item['type'],
                    'cashier_id' => $item['cashier_id'],
                    'bill_id' => $item['bill_id'],
                    'status' => $item['status'],
                    'created_by' => $item['created_by'],
                    'modified_by' => $item['modified_by'],
                    'created' => $item['created'],
                    'modified' => $item['modified'],
                ];
            }
            foreach (array_chunk($dataCreate,1000) as $data)
            {
                $this->depositHistoryRepository->insert($data);
            }

            DB::commit();

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return [
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_1000
            ];
        }
    }

    public function migrateDataDepositRefund($page, $limit)
    {
        try {
            DB::beginTransaction();
            $response = HrmService::graphQl(DepositRefundQueries::DepositRefundListing(['page' => $page, 'limit' => $limit]));
            $depositRefunds = $response['data']['DepositRefundListing']['data'];
            $depositRefundIds = Arr::pluck($response['data']['DepositRefundListing']['data'], 'id');
            $depositRefundExists = $this->depositRefundRepository->getByIds($depositRefundIds)->pluck('id')->toArray();
            $notExists = collect($depositRefunds)->whereNotIn('id', $depositRefundExists)->whereNotNull('master_profile_id');
            $dataCreate = [];
            foreach ($notExists as $item) {
                $dataCreate[] = [
                    'id' => $item['id'],
                    'master_profile_id' => $item['master_profile_id'],
                    'request_money' => $item['request_money'],
                    'status' => $item['status'],
                    'reason' => $item['reason'],
                    'expect_refund_date' => $item['date_expect_refund'],
                    'created_by' => $item['created_by'],
                    'modified_by' => $item['modified_by'],
                    'created' => $item['created'],
                    'modified' => $item['modified'],
                ];
            }
            foreach (array_chunk($dataCreate,1000) as $data)
            {
                $this->depositRefundRepository->insert($data);
            }

            DB::commit();

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return [
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_1000
            ];
        }
    }

    public function getConfigByRule($infoUser, $infoProfile)
    {
        // Lấy cọc theo config
        $depositConfig = [];
        foreach ($infoUser['master_profile'] as $user)
        {
            $configs = $this->depositConfigRepository->getConfigByRule([
                'region' => $user['region'],
                'province_id' => $user['province_id'],
                'station_id' => $user['station_id'],
                'department_id' => $user['department_id'],
                'position_id' => $user['position_id'],
                'work_type_id' => $user['work_type_id'],
                'date' => date(config('config.date_format'))
            ]);
            if ($configs->isEmpty()) {
                continue;
            }

            // Ưu tiên nếu có kho
            $config= $configs->whereNotNull('station_id')->last();
            if (!$config) {
                $config = $configs->whereNotNull('province_id')->last();
            }
            if (!$config) {
                $config = $configs->whereNotNull('region')->last();
            }
            if (!$config) {
                $config = $configs->first();
            }

            // lấy config có mức cọc cao hơn
            if ($config['payment_money'] > ($depositConfig['payment_money'] ?? 0)) {
                $depositConfig = [
                    'user_id' => $user['user_id'],
                    'payment_money' => $config->payment_money,
                    'receivables_at_work' => $config->receivable_at_work
                ];
            }
        }
        // Có bảo lãnh giới thiệu thì không phải đóng cọc lúc nhận việc
        $documentId = Arr::pluck($infoProfile['ProfileDocumentListing']['data'], 'document_id');
        if (in_array(ErpDocument::REFERRAL, $documentId)) {
            $depositConfig['receivables_at_work'] = Deposit::REFERRAL;
        };
        if (in_array(ErpDocument::STUDENT, $documentId)) {
            $mainProfile = $infoUser['main_profile'];
            $depositConfig = [
                'user_id' => $mainProfile ? $mainProfile['id'] : null,
                'payment_money' => Deposit::STUDENT,
                'receivables_at_work' => Deposit::STUDENT
            ];
        }
        return $depositConfig;
    }

    public function updateAndCreateDeposit($depositConfig, $dataCreate, $modifiedBy)
    {
        try {
            DB::beginTransaction();
            $this->depositRepository->updateByCondition($dataCreate['master_profile_id'], Deposit::NEW_STATE, [
                'payment_money' => $depositConfig['payment_money'],
                'state' => Deposit::OLD_STATE,
                'modified_by' => $modifiedBy
            ]);

            $result = $this->depositRepository->create($dataCreate);

            DB::commit();

            UpdateDataDepositHrmJob::dispatch([
                "update_by_mp_and_state" => [
                    'master_profile_id' => $dataCreate['master_profile_id'],
                    'state' => Deposit::NEW_STATE,
                    'data_update' => [
                        'payment_money' => $depositConfig['payment_money'],
                        'state' => Deposit::OLD_STATE,
                        'modified_by' => $modifiedBy
                    ]
                ],
                'update_or_create_deposit' => [
                    'data_update' => [...$dataCreate, 'id' => $result->id]
                ]
            ]);

            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return false;
        }

    }
    public function updateDeposit($currDeposit, $depositConfig, $dataUpdateOldDeposit, $modifiedBy)
    {
        try {
            DB::beginTransaction();
            $this->depositRepository->updateByCondition($currDeposit->master_profile_id, Deposit::NEW_STATE, $dataUpdateOldDeposit);
            $this->depositRepository->update($currDeposit->id, $depositConfig);

            UpdateDataDepositHrmJob::dispatch([
                "update_by_mp_and_state" => [
                    'master_profile_id' => $currDeposit->master_profile_id,
                    'state' => Deposit::NEW_STATE,
                    'data_update' => [
                        'payment_money' => $depositConfig['payment_money'],
                        'state' => Deposit::OLD_STATE,
                        'modified_by' => $modifiedBy
                    ]
                ],
                'update_or_create_deposit' => [
                    'data_update' => [...$depositConfig, ...['id' => $currDeposit->id, 'modified_by' => $modifiedBy]]
                ]
            ]);

            DB::commit();

            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return false;
        }

    }

    public function getDataInfoUser($masterProfileId)
    {
        $hrmService = resolve(HrmService::class);
        $infoUser = $hrmService->interactWithHrm(HrmService::HRM_API['info-user-by-mp'], [
                'master_profile_id' => $masterProfileId,
                'status_id' => [ErpUser::STATUS_LOCK, ErpUser::STATUS_ACTIVE]
            ])['data'] ?? [];
        $infoProfile = HrmService::graphQl(ProfileDocumentAndPauseWorkQueries::ProfileDocumentAndPauseWork(
                [
                    'master_profile_id' => $masterProfileId,
                    'status' => 'Đã duyệt',
                    'document_ids' => implode(',', [ErpDocument::STUDENT, ErpDocument::REFERRAL])
                ]
            ))['data'] ?? [];
        $isWorkAgain = Arr::first($infoProfile['PauseWorkHistoryListing']['data']);

        return [
            'info_user' => $infoUser,
            'info_profile' => $infoProfile,
            'is_work_again' => $isWorkAgain
        ];
    }

    public function updateDepositByRule($masterProfileId, $modifiedBy = null)
    {
        $dataInfoUser = $this->getDataInfoUser($masterProfileId);
        $infoUser = $dataInfoUser['info_user'];
        $infoProfile = $dataInfoUser['info_profile'];
        $isWorkAgain = $dataInfoUser['is_work_again'];
        $currDeposit = $this->depositRepository->getCurrentDeposit($masterProfileId, Deposit::NEW_STATE);
        $depositConfig = $this->getConfigByRule($infoUser, $infoProfile);
        // 1. Không có config cọc phù hợp => không phải đóng cọc
        // 2. Cọc bằng 0
        // 2.1. Nếu chưa có cọc thì không update bản ghi mới
        // 2.2 Nếu đã có bản ghi cọc và đã đóng cọc rồi thì không update mức cọc về 0
        if (!$depositConfig || (+$depositConfig['payment_money'] === 0 && (!$currDeposit || $currDeposit['total_deposited_money']))) {
            // Update trạng thái đóng cọc là đã hoàn thành
            UpdateStatusOnBoardHrmJob::dispatch([
                "master_profile_id" => $masterProfileId,
                "step" => "deposit",
                "status" => "done",
                "modified_by" => $modifiedBy ?? 1
            ]);
            return ['success' => true];
        };
        $dataCreate = [
            'master_profile_id' => $masterProfileId,
            'user_id' => $depositConfig['user_id'],
            'payment_money' => $depositConfig['payment_money'],
            'receivables_at_work' => $depositConfig['receivables_at_work'],
            'status' => Deposit::STATUS_LACK_DEPOSITS,
            'state' => Deposit::NEW_STATE,
            'created_by' => $modifiedBy ?? 1,
            "modified_by" => $modifiedBy ?? 1
        ];

        // Chưa có bản ghi cọc, hoặc đi làm lại mà đã hoàn đủ cọc thì tạo cọc mới
        if (!$currDeposit || ($isWorkAgain && $isWorkAgain['type'] == ErpPauseWorkHistory::COMEBACK && ($currDeposit->status == Deposit::STATUS_FULL_DEPOSITS_REFUND
                || (
                    $currDeposit->refund_money && $currDeposit->refund_money >= $currDeposit->total_deposited_money)
            ))) {
            if (!$this->updateAndCreateDeposit($depositConfig, $dataCreate, $modifiedBy)) {
                return ['success' => false, 'error' => true, 'errorCode' => AppErrorCodes::CODE_1000];
            }
            return ['success' => true];
        }
        $state = Deposit::NEW_STATE;
        // Hoàn đủ cọc hoặc số tiền hoàn > số tiền cọc, update state từ new -> old
        if (($currDeposit->status == Deposit::STATUS_FULL_DEPOSITS_REFUND
            || (
                $currDeposit->refund_money && $currDeposit->refund_money >= $currDeposit->total_deposited_money)
        )
        ) {
            $state =  Deposit::OLD_STATE;
        }

        $dataUpdateOldDeposit = [
            'state' => $state,
            'modified_by' => $modifiedBy ?? 1
        ];
        $totalRefundMoney = $currDeposit->refund_money;
        $totalDepositMoney = $currDeposit->total_deposited_money;
        if ($infoUser['master_profile'][0]['master_profile_status'] == ErpMasterProfile::DISABLE_STATUS) {
            if ($totalRefundMoney >= $totalDepositMoney) {
                $depositConfig['status'] = Deposit::STATUS_FULL_DEPOSITS_REFUND; //Hoàn trả đủ
            } else {
                $depositConfig['status'] = Deposit::STATUS_MISSING_DEPOSITS_REFUND; //Hoàn trả thiếu
            }
        } else {
            if (($totalDepositMoney - $totalRefundMoney) >= $depositConfig['payment_money'] || $depositConfig['payment_money'] == 0) {
                $depositConfig['status'] = Deposit::STATUS_ENOUGH_DEPOSITS; //Đủ cọc
            } else {
                $depositConfig['status'] = Deposit::STATUS_LACK_DEPOSITS; //Thiếu cọc
            }
        }

        if ($isWorkAgain && $isWorkAgain['type'] == ErpPauseWorkHistory::COMEBACK)
        {
            $dataUpdateOldDeposit['payment_money'] = $depositConfig['payment_money'];
            if (($totalDepositMoney - $totalRefundMoney) >= $depositConfig['payment_money'] || $depositConfig['payment_money'] == 0) {
                $dataUpdateOldDeposit['status'] = $depositConfig['status'] = 2; //Đủ cọc
            } else {
                $dataUpdateOldDeposit['status']  = $depositConfig['status'] = 1; //Thiếu cọc
            }
        }

        if (
            $isWorkAgain
            && in_array($isWorkAgain['type'], [ErpPauseWorkHistory::ARBITRARITY_QUIT, ErpPauseWorkHistory::NORMAL_QUIT, ErpPauseWorkHistory::FIRED])
        ) {
            return ['success' => true];
        }
        if (!$this->updateDeposit($currDeposit, $depositConfig, $dataUpdateOldDeposit, $modifiedBy)) {
            return ['success' => false, 'error' => true, 'errorCode' => AppErrorCodes::CODE_1000];
        }
        return ['success' => true];
    }

    public function checkPerViewDeposit()
    {
        if (Auth::canPer('deposit.view', throwException: false)) {
            return [
                'success' => true,
                'stations' => []
            ];
        }
        if (in_array(Auth::user()->group_id, [ErpUserGroups::MODULE_MANAGER, ErpUserGroups::DISTRIBUTOR, ErpUserGroups::DIST_CASH])) {
            return [
                'success' => true,
                'station' => [Auth::user()->station_id]
            ];
        }
        if (Auth::user()->group_id == ErpUserGroups::HR) {
            $hrmService = resolve(HrmService::class);
            $stationManagement = $hrmService->interactWithHrm(HrmService::HRM_API['get-station-management'], ['user_id' => Auth::id()])['data'] ?? [];

            if (empty($stationManagement)) {
                return [
                    'success' => false,
                    'stations' => []
                ];
            }

            return [
                'success' => true,
                'stations' => $stationManagement
            ];
        }

        return [
            'success' => false,
            'stations' => []
        ];
    }

    public function getAll()
    {
        $canPer = $this->checkPerViewDeposit();
        if (!$canPer['success']) {
            return [
                'success' => false,
                'error' => AppErrorCodes::CODE_1101
            ];
        }
        $stationManagement = $canPer['stations'];

        // TODO: conditions
        $listDepositId = $this->depositRepository->getDepositByConditions($conditions);



    }
}
