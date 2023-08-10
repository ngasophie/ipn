<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class QRBankRequest extends Model
{
    protected $fillable = [
        'request_id',
        'request_body',
    ];

    protected $table = 'qr_bank_requests';

}
