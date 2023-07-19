<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class StationDepositConfig extends Model
{
    protected $fillable = [
        'deposit_config_id',
        'province_deposit_config_id',
        'station_id',
        'created_by',
        'modified_by',
    ];

    protected $table = 'station_deposit_configs';

}
