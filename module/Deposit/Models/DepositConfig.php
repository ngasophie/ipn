<?php

namespace Module\Deposit\Models;

use Illuminate\Database\Eloquent\Model;

class DepositConfig extends Model
{
    protected $fillable = [
        'department_id',
        'payment_money',
        'receivable_at_work',
        'from',
        'to',
        'created_by',
        'modified_by',
    ];

    protected $table = 'deposit_configs';
}
