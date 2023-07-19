<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class ProvinceDepositConfig extends Model
{
    protected $fillable = [
        'deposit_config_id',
        'deposit_config_region_id',
        'province_id',
        'created_by',
        'modified_by',
    ];

    protected $table = 'province_deposit_configs';

}
