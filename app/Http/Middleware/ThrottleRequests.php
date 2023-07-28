<?php

namespace App\Http\Middleware;

use App\Support\AppErrorMessages;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Routing\Middleware\ThrottleRequests as CoreThrottleRequests;

class ThrottleRequests extends CoreThrottleRequests
{
    protected function buildException($request, $key, $maxAttempts, $responseCallback = null)
    {
        $retryAfter = $this->getTimeUntilNextRetry($key);

        $headers = $this->getHeaders(
            $maxAttempts,
            $this->calculateRemainingAttempts($key, $maxAttempts, $retryAfter),
            $retryAfter
        );

        $mes = AppErrorMessages::getErrorMessageTrans(AppErrorCodes::CODE_1006, ['retryAfter' => format_time($retryAfter)]);

        return is_callable($responseCallback)
            ? new \HttpResponseException($responseCallback($request, $headers))
            : new ThrottleRequestsException($mes, null, $headers);
    }
}
