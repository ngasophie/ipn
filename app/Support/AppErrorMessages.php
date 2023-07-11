<?php

namespace App\Support;

use App\Support\Constants\AppErrorCodes;

/**
 * Class AppErrorMessages.
 */
class AppErrorMessages
{
    /**
     * @param mixed $code
     * @param mixed $params
     *
     * @return string
     */
    public static function getErrorMessage($code, $params = [])
    {
        $message = 'Unknown';

        if (in_array($code, AppErrorCodes::ALL_CODES())) {
            $getTransMessage = static::getErrorMessageTrans($code, $params);
            $message         = !empty($getTransMessage) ? $getTransMessage : $message;
        }

        return $message;
    }

    /**
     * @param array $params
     */
    public static function getErrorMessageTrans($code, $params = []): ?string
    {
        $transKey = "error.$code";
        $message  = __($transKey, $params);

        return $message !== $transKey ? $message : null;
    }

    /**
     * Get all error codes with message.
     */
    public static function getErrors(bool $withMessage = true): array
    {
        if ($withMessage) {
            return collect(AppErrorCodes::ALL_CODES())->mapWithKeys(function ($code) {
                return [$code => static::getErrorMessageTrans($code)];
            })->toArray();
        } else {
            return AppErrorCodes::ALL_CODES();
        }
    }
}
