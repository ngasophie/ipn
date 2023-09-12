<?php

namespace Module\Deposit\Services;

use App\Models\Erp\ErpDocument;
use App\Models\Erp\ErpUser;
use App\Services\EWallet\EWalletService;
use App\Services\HRM\HrmService;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Module\Deposit\Models\DepositHistory;
use Module\Deposit\Repositories\DepositConfigRepository;
use Module\Deposit\Repositories\DepositHistoryInfoRepository;
use Module\Deposit\Repositories\QRBankRequestRepository;
use Module\Deposit\Supports\GraphqlQueries\ProfileDocumentAndPauseWorkQueries;

class DepositService
{
    protected $depositHistoryInfoRepository;
    protected $qrBankRequestRepository;

    public function __construct(
        DepositHistoryInfoRepository $depositHistoryInfoRepository,
        QRBankRequestRepository $qrBankRequestRepository,
        DepositConfigRepository $depositConfigRepository
    ) {
        $this->depositHistoryInfoRepository = $depositHistoryInfoRepository;
        $this->qrBankRequestRepository = $qrBankRequestRepository;
        $this->depositConfigRepository = $depositConfigRepository;
    }
    public function paymentViaQR($data)
    {
        // Validate ref_bank_id
        $existRefBankId = $this->depositHistoryInfoRepository->getByRefBankId($data['ref_bank_id']);
        if ($existRefBankId) {
            return [
                'success' => true,
                'data' => [
                    'deposit_history_id' => $existRefBankId->deposit_history_id
                ]
            ];
        }
        $info = $this->depositHistoryInfoRepository->create([
            'ref_bank_id' => $data['ref_bank_id'],
            'request_header' => $data['request_header'],
            'request_body' => $data['request_body'],
            ]);
        // Call sang HRM lưu thông tin
        $hrmService = resolve(HrmService::class);
        $res = $hrmService->createDepositHistory([
            ...$data,
            'type' => DepositHistory::TYPE_PAY_DEPOSIT,
            'status' => DepositHistory::STATUS_ACCOUNTANT_CONFIRM,
            'payment_method' => DepositHistory::PAYMENT_VIA_QR
        ]);
        if ($res['success']) {
            $this->depositHistoryInfoRepository->update($info, ['deposit_history_id' => $res['data']['id']]);

            return [
                'success' => true,
                'data' => [
                    'deposit_history_id' => $res['data']['id']
                ]
            ];
        }

        return $res;
    }

    public function generateQr()
    {
        // Get info deposit
        $hrmService = resolve(HrmService::class);
        $depositInfo = $hrmService->getInfoDepositByUser(['user_id' => Auth::id()]);
        if ($depositInfo['success']) {
            // Gen request_id
            $id = Str::uuid();
            $amount = $depositInfo['data']['receivables_at_work'] - $depositInfo['data']['total_deposited_money'];
            if ($amount <= 0) {
                return [
                    'success' => false,
                    'error' => true,
                    'errorCode' => AppErrorCodes::CODE_4001
                ];
            }
            $data = [
                'codId' => $depositInfo['data']['user_id'],
                'amount' => $amount,
                'bankCode' => 'tcb', // mặc định tcb
                'requestId' => $id,
                'codName' => $depositInfo['data']['fullname'],
                'username' => $depositInfo['data']['username'],
                'stationName' => $depositInfo['data']['station_name'],
                'stationCode' => $depositInfo['data']['station_id'],
                'position' => 'COD', // fix cứng
            ];
            // Lưu lại request
            $this->qrBankRequestRepository->create([
                'request_id' => $id,
                'request_body' => json_encode($data)
            ]);
            // gen QR
            $eWalletService = resolve(EWalletService::class);
            $res = $eWalletService->generateQR($data);
            if ($res && $res['success']) {
                return [
                    'success' => true,
                    'data' => [
                        'bank' => [
                            'account_holder' => $res['data']['bankAccName'],
                            'account_number' => $res['data']['bankAccNo'],
                            'bank' => $res['data']['bankName'],
                            'logo' => $res['data']['logo'],
                        ],
                        'qr_code' => $res['data']['qrData']
                    ]
                ];
            }
            return [
                'success' => false,
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_4002
            ];
        }
        return $depositInfo;
    }

    public function getConfigByRule($infoUser, $infoProfile)
    {
        // Lấy cọc theo config
        $depositConfig = [];
        foreach ($infoUser as $user)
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

            // Ưu tiên nếu có kho
            $config= $configs->whereNotNull('station_id')->last();
            if (!$config) {
                $config = $configs->whereNotNull('province_id')->last();
            }
            if (!$config) {
                $config = $configs->whereNotNull('region')->last();
            }
            if (!$config) {
                $config = $config->first();
            }

            // lấy config có mức cọc cao hơn
            if ($config['payment_money'] > ($depositConfig['payment_money'] ?? 0)) {
                $depositConfig = [
                    'user_id' => $user->id,
                    'payment_money' => $config->payment_money,
                    'receivables_at_work' => $config->receivable_at_work
                ];
            }
        }
        // Có bảo lãnh giới thiệu thì không phải đóng cọc lúc nhận việc
        $documentId = Arr::pluck($infoProfile['ProfileDocumentListing']['data'], 'document_id');
        if (in_array(ErpDocument::BL_GIOI_THIEU, $documentId)) {
            $depositConfig['receivables_at_work'] = 0;
        };
        if (in_array(ErpDocument::THE_SINH_VIEN, $documentId)) {
            $mainProfile =$infoUser->where('emp_profile_id', 'main_profile_id')->first();
            $depositConfig = [
                'user_id' => $mainProfile ? $mainProfile->user_id : null,
                'payment_money' => ErpDeposit::SINH_VIEN,
                'receivables_at_work' => ErpDeposit::SINH_VIEN
            ];
        }
        return $depositConfig;
    }

    public function updateDepositByRule($masterProfileId)
    {
        $hrmService = resolve(HrmService::class);
        $infoUser = $hrmService->interactWithHrm(HrmService::HRM_API['info-user-by-mp'], [
            'master_profile_id' => $masterProfileId,
            'status_id' => [ErpUser::STATUS_DEACTIVATE, ErpUser::STATUS_ACTIVE]
        ])['data'] ?? [];
        $infoProfile = HrmService::graphQl(ProfileDocumentAndPauseWorkQueries::ProfileDocumentAndPauseWork(
            [
                'master_profile_id' => $masterProfileId,
                'status' => 'Đã duyệt'
            ]
        ))['data'] ?? [];
        $depositConfig = $this->getConfigByRule($infoUser, $infoProfile);

    }
}
