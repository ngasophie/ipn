<?php

namespace App\Support;

use App\Jobs\ActivityLogsJob;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class AdminLogHelper
{
    public const SYSTEM_ID = 1;
    public const INSERT    = 'INSERT';
    public const UPDATE    = 'UPDATE';
    public const DELETE    = 'DELETE';

    public static function insertLog($params = [])
    {
        $now    = now();
        $params = Arr::only($params, [
            'query_info',
            'admin_id',
            'table',
            'fromable_type',
            'fromable_id',
            'file_info',
            'data_after',
            'data_before',
            'ip_address',
            'action',
        ]);

        $insertData  = [
            'in_year'    => $now->year,
            'in_month'   => $now->month,
            'table'      => $params['table'] ?? '',
            'created_at' => $now,
        ];

        if (empty($params['admin_id'])) {
            $params['admin_id'] = Auth::id();
        }
        if (empty($params['ip_address'])) {
            $params['ip_address'] = getIp();
        }

        $headers = getallheaders();
        unset($headers['Authorization'], $headers['authorization']);
        $params['header_info'] = json_encode($headers);
        if (empty($params['header_info'])) {
            unset($params['header_info']);
        }

        $insertData = array_merge($insertData, $params);
        ActivityLogsJob::dispatch($insertData);
    }
}
