<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Model;

class CallLog extends Model
{
    protected $table      = 'call_logs';
    protected $connection = 'mysql_erp_log';

    protected $casts = [
        'calldate'   => 'datetime',
        'hangupdate' => 'datetime',
        'answerdate' => 'datetime',
        'update_at'  => 'datetime',
    ];

    public const CREATED_AT = 'calldate';
    public const UPDATED_AT = 'update_at';

    public const ANSWERED = 8;
}
