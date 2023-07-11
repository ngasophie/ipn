<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class LogRequest.
 */
class LogRequest
{
    protected const RESPONSE_MAX_LENGTH = 200;

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     */
    public function handle($request, \Closure $next)
    {
        return $next($request);
    }

    /**
     * Perform any final actions for the request lifecycle.
     *
     * @param \Symfony\Component\HttpFoundation\Response $response
     * @param mixed                                      $request
     *
     * @return void
     */
    public function terminate(Request $request, $response)
    {
        $uri = $request->getUri();
        if (str_contains($uri, 'api/ping')
            || str_contains($uri, 'api\/ping')
            || '/' === $request->path()
        ) {
            return;
        }
        // At this point the response has already been sent to the browser so any
        // modification to the response (such adding HTTP headers) will have no effect
        if (defined('LARAVEL_START') && !$request->isMethod('OPTIONS')) {
            $payloadToken = decode_jwt($request->bearerToken());
            $headers      = [
                'user-agent'         => $request->header('user-agent'),
                'x-origin-client-ip' => $request->header('x-origin-client-ip'),
                'apptype'            => $request->header('apptype'),
                'appversion'         => $request->header('appversion'),
                'deviceid'           => $request->header('deviceid'),
                'devicename'         => $request->header('devicename'),
                'token-sub'          => !empty($payloadToken['sub']) ? $payloadToken['sub'] : '',
            ];
            $params  = $request->all();

            if (isset($params['password'])) {
                unset($params['password']);
            }

            $params  = array_filter($params, fn ($v, $k) => !is_null($v), ARRAY_FILTER_USE_BOTH);

            $logRequest = [
                'header'      => $headers,
                'params'      => $params,
                'response'    => substr($response->getContent() ?? '', 0, self::RESPONSE_MAX_LENGTH),
                'status'      => $response->getStatusCode(),
                'urt-seconds' => microtime(true) - LARAVEL_START,
            ];

            Log::info('Access log', $logRequest);
        }
    }
}
