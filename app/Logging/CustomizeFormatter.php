<?php

namespace App\Logging;

use Monolog\Formatter\JsonFormatter;

class CustomizeFormatter extends JsonFormatter
{
    public const MSG_MAX_LENGTH = 2000;

    public function format($record): string
    {
        $payloadToken = decode_jwt(request()->bearerToken());
        $recordLog    = [
            'time'            => now()->format('Y-m-d H:i:s'),
            'channel'         => $record['channel'],
            'level'           => $record['level'],
            'level_name'      => $record['level_name'],
            'time_local'      => $record['datetime'],
            'context'         => $record['context'],
            'request'         => request()->method() . ' ' . request()->path(),
            'token-sub'       => !empty($payloadToken['sub']) ? $payloadToken['sub'] : '',
            'msg'             => substr($record['message'], 0, self::MSG_MAX_LENGTH),
        ];

        if (!empty($record['extra'])) {
            $recordLog['payload']['extra'] = $record['extra'];
        }

        return $this->toJson($this->normalize($recordLog), true) . ($this->appendNewline ? "\n" : '');
    }
}
