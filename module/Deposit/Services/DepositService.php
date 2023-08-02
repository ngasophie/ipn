<?php

namespace Module\Deposit\Services;

use App\Services\HRM\HrmService;
use Module\Deposit\Models\DepositHistory;
use Module\Deposit\Repositories\DepositHistoryInfoRepository;

class DepositService
{
    protected $depositHistoryInfoRepository;

    public function __construct(
        DepositHistoryInfoRepository $depositHistoryInfoRepository
    ) {
        $this->depositHistoryInfoRepository = $depositHistoryInfoRepository;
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

    }

}
