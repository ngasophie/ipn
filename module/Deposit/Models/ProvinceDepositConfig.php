<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class ProvinceDepositConfig extends Model
{
    protected $fillable = [
        'deposit_config_id',
        'region_deposit_config_id',
        'province_id',
        'created_by',
        'modified_by',
    ];

    protected $table = 'province_deposit_configs';

    /**
     * The name of the "created at" column.
     *
     * @var string
     */
    public const CREATED_AT = 'created';

    /**
     * The name of the "updated at" column.
     *
     * @var string
     */
    public const UPDATED_AT = 'modified';

}
