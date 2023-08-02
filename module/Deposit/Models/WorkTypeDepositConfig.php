<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class WorkTypeDepositConfig extends Model
{
    protected $fillable = [
        'deposit_config_id',
        'position_deposit_config_id',
        'work_type_id',
        'created_by',
        'modified_by',
    ];

    protected $table = 'work_type_deposit_configs';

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
