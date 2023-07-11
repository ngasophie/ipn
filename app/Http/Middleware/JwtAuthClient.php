<?php

namespace App\Http\Middleware;

use App\Services\Auth\AuthService;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Facades\Log;

class JwtAuthClient
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param null|mixed               $scopeTag
     *
     * @return mixed
     */
    public function handle($request, \Closure $next, $scopeTag = null)
    {
        $token = $request->bearerToken();
        $auth  = app(AuthService::class);
        try {
            if (!empty($token)) {
                $scopes = (!empty($scopeTag)) ? AuthService::SCOPES[$scopeTag] : [];
                // xac thuc token tu clien khac goi sang
                if ($auth->verifyTokenByScope($token, $scopes)) {
                    return $next($request);
                }
            } else {
                Log::warning('Token is empty. Header: ' . json_encode($request->header()) . ' ===> Body: ' . json_encode($request->all()));
            }

            return response_error(AppErrorCodes::CODE_1103, null, [], [], 401);
        } catch (\Exception $e) {
            Log::warning('Token Error. Header: ' . json_encode($request->header()) . ' ===> Body: ' . json_encode($request->all()) . ' Message: ' . $e->getMessage());

            return response_error(AppErrorCodes::CODE_1103, null, [], [], 401);
        }
    }
}
