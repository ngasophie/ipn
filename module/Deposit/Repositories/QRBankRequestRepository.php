<?php

namespace Module\Deposit\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Deposit\Models\DepositHistoryInfo;
use Module\Deposit\Models\QRBankRequest;

class QRBankRequestRepository extends BaseRepository
{
    public function getModelClass()
    {
        return QRBankRequest::class;
    }

    public function getByRequestId($requestId)
    {
        return $this->_model->where('request_id', $requestId)->first();
    }
}
