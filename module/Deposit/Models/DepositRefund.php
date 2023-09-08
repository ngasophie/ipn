<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class DepositRefund extends Model
{
    protected $fillable = [
        'id',
        'master_profile_id',
        'request_money',
        'status',
        'reason',
        'date_expect_refund',
        'created_by',
        'modified_by',
        'created',
        'modified',
    ];

    protected $table = 'deposit_refunds';

    public const PAGE = 1;
    public const LIMIT = 10;

    public const DELETED = 1;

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
