<?php

namespace Module\Recruitment\Http\Middleware;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Request;

/**
 * Class CheckDeviceIdOnRequest.
 */
class CheckDeviceIdOnRequest
{
    protected const PARAM_KEY_ON_HEADER = 'Device-ID';

    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, \Closure $next)
    {
        if (empty($request->header(self::PARAM_KEY_ON_HEADER))) {
            return response_error(AppErrorCodes::CODE_10000);
        }

        return $next($request);
    }
}
