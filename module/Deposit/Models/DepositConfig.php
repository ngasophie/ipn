<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class DepositConfig extends Model
{
    protected $fillable = [
        'id',
        'department_id',
        'payment_money',
        'receivable_at_work',
        'from',
        'to',
        'is_deleted',
        'created_by',
        'modified_by',
    ];

    protected $table = 'deposit_configs';

    public const PAGE  = 1;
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
