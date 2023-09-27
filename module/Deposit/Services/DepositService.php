<?php

namespace Module\Deposit\Services;

use App\Services\EWallet\EWalletService;
use App\Services\HRM\HrmService;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Module\Deposit\Models\DepositHistory;
use Module\Deposit\Repositories\DepositHistoryInfoRepository;
use Module\Deposit\Repositories\QRBankRequestRepository;

class DepositService
{
    protected $depositHistoryInfoRepository;
    protected $qrBankRequestRepository;

    public function __construct(
        DepositHistoryInfoRepository $depositHistoryInfoRepository,
        QRBankRequestRepository $qrBankRequestRepository
    ) {
        $this->depositHistoryInfoRepository = $depositHistoryInfoRepository;
        $this->qrBankRequestRepository      = $qrBankRequestRepository;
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
}
