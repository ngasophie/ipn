<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class PositionDepositConfig extends Model
{

    protected $fillable = [
        'deposit_config_id',
        'position_id',
        'created_by',
        'modified_by',
    ];

    protected $table = 'position_deposit_configs';
}
