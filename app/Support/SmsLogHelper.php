<?php

namespace App\Support;

use App\Jobs\SmsLogsJob;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class SmsLogHelper
{
    public const SYSTEM_ID = 1;
    public const INSERT    = 'INSERT';
    public const UPDATE    = 'UPDATE';
    public const DELETE    = 'DELETE';

    public static function insertLog($params = [])
    {
        $now    = now();
        $params = Arr::only($params, [
            'user_id',
            'phone',
            'content',
            'sms_type',
            'url',
            'admin_id',
            'header_info',
            'file_info',
        ]);

        $insertData  = [
            'in_year'      => $now->year,
            'in_month'     => $now->month,
            'created_at'   => $now,
        ];

        if (empty($params['admin_id'])) {
            $params['admin_id'] = Auth::id();
        }

        $headers = getallheaders();
        unset($headers['Authorization'], $headers['authorization']);
        $params['header_info'] = json_encode($headers);
        if (empty($params['header_info'])) {
            unset($params['header_info']);
        }

        $insertData = array_merge($insertData, $params);
        SmsLogsJob::dispatch($insertData);
    }
}
