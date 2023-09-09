<?php

namespace Module\Deposit\Services;

use App\Services\EWallet\EWalletService;
use App\Services\HRM\HrmService;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Module\Deposit\Jobs\MigrateDataDepositHistoryJob;
use Module\Deposit\Jobs\MigrateDataDepositJob;
use Module\Deposit\Jobs\MigrateDataDepositRefundJob;
use Module\Deposit\Models\DepositHistory;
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

    public function __construct(
        DepositHistoryInfoRepository $depositHistoryInfoRepository,
        QRBankRequestRepository $qrBankRequestRepository,
        DepositRepository $depositRepository,
        DepositHistoryRepository $depositHistoryRepository,
        DepositRefundRepository $depositRefundRepository
    ) {
        $this->depositHistoryInfoRepository = $depositHistoryInfoRepository;
        $this->qrBankRequestRepository = $qrBankRequestRepository;
        $this->depositRepository = $depositRepository;
        $this->depositHistoryRepository = $depositHistoryRepository;
        $this->depositRefundRepository = $depositRefundRepository;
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

    public function handleMigrateDataDeposit()
    {
        try {
            $response = HrmService::graphQl(DepositQueries::DepositListing(['limit' => 1]));
            $total = $response['data']['DepositListing']['total'];

            $limit = 5000; // Lấy 1 lần 5k bản ghi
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
        } catch (\Exception $e) {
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
            $limit = 5000; // Lấy 1 lần 5k bản ghi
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
        } catch (\Exception $e) {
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
            $limit = 5000; // Lấy 1 lần 5k bản ghi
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
        } catch (\Exception $e) {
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
            $response = HrmService::graphQl(DepositQueries::DepositListing(['page' => $page, 'limit' => $limit]));
            $depositIds = Arr::pluck($response['data']['DepositListing']['data'], 'id');
            $deposits = $this->depositRepository->getByIds($depositIds);
            foreach ($response['data']['DepositListing']['data'] as $item) {
                try {
                    // Lưu theo department
                    $checkExist = $deposits->where('id', $item['id'])->first();
                    if(!$checkExist) {
                        $this->depositRepository->create([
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
                        ]);
                    }
                } catch (\Exception $e) {
                    report($e);
                    continue;
                }
            }

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Exception $e) {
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
            $response = HrmService::graphQl(DepositHistoryQueries::DepositHistoryListing(['page' => $page, 'limit' => $limit]));
            $depositHistoryIds = Arr::pluck($response['data']['DepositHistoryListing']['data'], 'id');
            $depositHistories = $this->depositHistoryRepository->getByIds($depositHistoryIds);
            foreach ($response['data']['DepositHistoryListing']['data'] as $item) {
                try {
                    // Lưu theo department
                    $checkExist = $depositHistories->where('id', $item['id'])->first();
                    if(!$checkExist) {
                        $this->depositHistoryRepository->create([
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
                        ]);
                    }
                } catch (\Exception $e) {
                    report($e);
                    continue;
                }
            }

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Exception $e) {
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
            $response = HrmService::graphQl(DepositRefundQueries::DepositRefundListing(['page' => $page, 'limit' => $limit]));
            $depositRefundIds = Arr::pluck($response['data']['DepositRefundListing']['data'], 'id');
            $depositRefundIds = $this->depositRefundRepository->getByIds($depositRefundIds);
            foreach ($response['data']['DepositRefundListing']['data'] as $item) {
                try {
                    // Lưu theo department
                    $checkExist = $depositRefundIds->where('id', $item['id'])->first();
                    if(!$checkExist) {
                        $this->depositRefundRepository->create([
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
                        ]);
                    }
                } catch (\Exception $e) {
                    report($e);
                    continue;
                }
            }

            return [
                'success' => true,
                'data' => []
            ];
        } catch (\Exception $e) {
            report($e);

            return [
                'error' => true,
                'errorCode' => AppErrorCodes::CODE_1000
            ];
        }
    }
}
