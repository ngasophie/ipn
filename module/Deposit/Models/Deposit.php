<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    protected $fillable = [
        'id',
        'master_profile_id',
        'user_id',
        'state',
        'payment_money',
        'receivables_at_work',
        'status',
        'note',
        'created_by',
        'modified_by',
        'created',
        'modified',
    ];

    protected $table = 'deposits';

    public const PAGE = 1;
    public const LIMIT = 10;

    public const DELETED = 1;

    public const STUDENT = 1000000;
    public const REFERRAL = 0;

    public const OLD_STATE = 'old';
    public const NEW_STATE = 'new';

    // constants of status
    const STATUS_LACK_DEPOSITS = 1;
    const STATUS_ENOUGH_DEPOSITS = 2;
    const STATUS_MISSING_DEPOSITS_REFUND = 3;
    const STATUS_FULL_DEPOSITS_REFUND = 4;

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

