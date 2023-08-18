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

    public const REGION_MB  = 'MB';
    public const REGION_MT  = 'MT';
    public const REGION_MN  = 'MN';
    public const REGION_HN  = 'HN';
    public const REGION_HCM = 'HCM';

    public const REGION_CODE = [
        self::REGION_HN,
        self::REGION_HCM,
        self::REGION_MB,
        self::REGION_MT,
        self::REGION_MN,
    ];

    public const REGION_NAME = [
        self::REGION_HN  => 'Hà Nội',
        self::REGION_HCM => 'Hồ Chí Minh',
        self::REGION_MB  => 'Miền Bắc',
        self::REGION_MT  => 'Miền Trung',
        self::REGION_MN  => 'Miền Nam',
    ];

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
