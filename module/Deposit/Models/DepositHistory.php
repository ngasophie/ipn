<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class DepositHistory extends Model
{
    public const PAYMENT_METHOD_CAST                     = 1;
    public const PAYMENT_METHOD_TRANFER_MONEY            = 2;
    public const PAYMENT_METHOD_CLEARING_REFUND          = 3;
    public const PAYMENT_METHOD_PENALTY_ASSET            = 4;
    public const PAYMENT_METHOD_ADVANCED_PAYMENT         = 5;
    public const PAYMENT_VIA_QR                          = 6;
    public const TYPE_PAY_DEPOSIT                        = 1;
    public const TYPE_REFUND_DEPOSIT                     = 2;
    public const STATUS_NOT_APPROVED                     = 'unapproved';
    public const STATUS_COORDINATOR_CONFIRM              = 'coordinator_confirm';
    public const STATUS_COORDINATOR_REFUSE               = 'coordinator_refuse';
    public const STATUS_ACCOUNTANT_CONFIRM               = 'accountant_confirm';
    public const STATUS_ACCOUNTANT_REFUSE                = 'accountant_refuse';
    public const STATUS_DELETED                          = 'deleted';

    protected $fillable = [
        'id',
        'deposit_id',
        'deposited_money',
        'date_time',
        'payment_method',
        'file',
        'type',
        'cashier_id',
        'bill_id',
        'status',
        'created_by',
        'modified_by',
        'created',
        'modified',
    ];

    protected $table = 'deposit_histories';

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
