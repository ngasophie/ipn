<?php

namespace App\Support;

use App\Services\GhtkIdAuth\GhtkIdAuthService;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Facades\Http;

class GnotifyHelper
{
    public const SEND_SMS_PATH      = '/api/v1/notify/send/sms';
    public const SEND_EMAIL_PATH    = '/api/v1/notify/send/email';

    private const TIMEOUT_LIMIT = 15;

    public static function sendSmsByGnotify($phone, $content, $data = [])
    {
        $apiUrl  = config('gnotify.host') . self::SEND_SMS_PATH;

        $templateIds = config('gnotify.template_id');
        $templateIds = json_decode($templateIds, true);
        if (empty($templateIds)) {
            report(AppErrorCodes::getErrorMessage(AppErrorCodes::CODE_5000));

            return false;
        }

        $templateId = $templateIds[$data['type']] ?? null;
        unset($data['type']);

        $token        = GhtkIdAuthService::authenticateErp('gnotify');
        $headerAuth   = 'Bearer ' . $token;
        $header       = [
            'Authorization' => $headerAuth,
            'Auth-Kind'     => 'ghtkid-direct',
        ];
        $params       = [
            'from' => [
                'name' => 'GHTK',
            ],
            'to' => [
                [
                    'name' => $phone,
                ],
            ],
            'template_id'  => $templateId,
            'content'      => [
                'plain_text' => $content, // 'This is email from {{.System}} system',
            ],
        ];
        if (!empty($data)) {
            $params['data'] = $data;
        }

        return Http::withHeaders($header)->timeout(self::TIMEOUT_LIMIT)->post($apiUrl, $params);
    }
}
