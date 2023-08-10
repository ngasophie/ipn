<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class DepositHistoryInfo extends Model
{
    protected $fillable = [
        'ref_bank_id',
        'deposit_history_id',
        'request_header',
        'request_body',
    ];

    protected $table = 'deposit_history_infos';

}
