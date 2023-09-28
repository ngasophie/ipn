<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** @mixin Builder */
class ErpPauseWorkHistory extends Authenticatable
{
    const ACTIVE           = 0;
    const DELETED          = 1;
    const SUSPEND          = 'suspend'; // Đình chỉ
    const OFF_NO_SALARY    = 'off_no_salary'; // Nghỉ không lương dài hạn
    const PAUSE            = 'pause'; // Tạm hoãn hợp đồng
    const NORMAL_QUIT      = 'normal_quit'; // Nghỉ đúng quy trình
    const ARBITRARITY_QUIT = 'arbitrarily_quit'; // Nghỉ ngang
    const CANCEL_RESIGN    = 'cancel_resign';
    const FIRED            = 'fired'; // Cho thôi việc
    const COMEBACK         = 'comeback'; // Đi làm lại
    const EXPRIRED_CONTRACT_REASON = 'contract_expired';
    const COMEBACK_TEXT    = 'Đi làm lại';
}
