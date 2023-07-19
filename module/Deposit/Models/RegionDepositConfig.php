<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class RegionDepositConfig extends Model
{
    protected $fillable = [
        'deposit_config_id',
        'region',
        'created_by',
        'modified_by',
    ];
    protected $table = 'region_deposit_configs';

}
