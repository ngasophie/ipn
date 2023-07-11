<?php

namespace App\Http\Middleware;

use App\Services\Auth\AuthService;
use App\Support\Constants\AppErrorCodes;
use App\Support\Constants\HttpStatusCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Jose\Component\Signature\Serializer\CompactSerializer;
use Jose\Component\Signature\Serializer\JWSSerializerManager;

class JwtAuth
{
    protected array $additionalErrorCode = [];

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return mixed
     */
    public function handle($request, \Closure $next)
    {
        $token      = $request->bearerToken();
        $gchatToken = $request->header('GchatToken');

        $auth = app(AuthService::class);
        try {
            if (Auth::check()) {
                return $next($request);
            }

            if (empty($token) && empty($gchatToken)) {
                $this->additionalErrorCode = [AppErrorCodes::CODE_1107];

                Log::warning(
                    'Token is empty. Header: ' . json_encode($request->header()) . ' ===> Body: ' . json_encode(
                        $request->all()
                    )
                );
            }

            if (!empty($gchatToken) && 'null' !== $gchatToken) {
                $this->additionalErrorCode[] = AppErrorCodes::CODE_1109;

                $gchatData = $auth->verifyGchatToken($gchatToken);
                $userInfo  = $gchatData ? $gchatData['data'] : null;
                if ($userInfo && !empty($userInfo['username'])) {
                    $auth->loginByUsername($userInfo['username']);

                    $this->additionalErrorCode = [];

                    return $next($request);
                }
            }

            if (!empty($token)) {
                $this->additionalErrorCode[] = AppErrorCodes::CODE_1108;

                $serializerManager = new JWSSerializerManager([
                    new CompactSerializer(),
                ]);
                $jwtToken = $serializerManager->unserialize($token);
                $claims   = json_decode($jwtToken->getPayload(), true);

                $scopes = ('GET' == $request->method()) ? $auth::SCOPES['api_get_method'] : $auth::SCOPES['api_post_method'];

                // server ecom chuyển hướng sang
                if ('erp' == $claims['aud'] && $auth->verifyTokenByScope($token, $scopes)) {
                    if ($request->header('username')) {
                        $auth->loginByUsername($request->header('username'));
                    }

                    $this->additionalErrorCode = [];

                    return $next($request);
                }

                // client login bằng IAM token
                if ($auth->verifyToken($token)) {
                    $iam = $auth->getUserInfo($token);
                    if (!empty($iam) && $auth->loginByIam($iam)) {
                        $this->additionalErrorCode = [];

                        return $next($request);
                    }
                }
            }
        } catch (\Exception $e) {
            logger()->warning(
                'Token Error. Header: ' . json_encode($request->header()) . ' ===> Body: ' . json_encode(
                    $request->all()
                ) . ' Message: ' . $e->getMessage()
            );
        }

        return response_error(
            AppErrorCodes::CODE_1103,
            null,
            $this->additionalErrorCode,
            [],
            HttpStatusCode::STATUS_UNAUTHORIZED
        );
    }
}
