<?php

namespace App\Exceptions;

use App\Jobs\GchatSendMessageJob;
use App\Support\Constants\AppErrorCodes;
use App\Support\Constants\HttpStatusCode;
use GuzzleHttp\Exception\ConnectException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Jose\Component\Checker\InvalidClaimException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * @throws \Throwable
     *
     * @return mixed|void
     */
    public function report(\Throwable $e)
    {
        // Lỗi token không hợp lệ
        if ($e instanceof InvalidClaimException
            || $e instanceof ValidationException
            || $e instanceof UnauthorizedException
        ) {
            return;
        }
        $userAgent    = request()->header('user-agent');
        $payloadToken = decode_jwt(request()->bearerToken());
        $mesError     = 'URL ' . request()->fullUrl();
        $mesError .= ' with IP ' . getIp();
        $mesError .= ' user-agent ' . $userAgent;
        $mesError .= ' app-type ' . request()->header('apptype');
        $mesError .= ' device-name ' . request()->header('devicename');
        $mesError .= ' token-sub ' . (!empty($payloadToken['sub']) ? $payloadToken['sub'] : '');
        $mesError = substr($mesError . ' Detail ' . $e, 0, 1200);

        $ipRangesSecurity = config('config.ghtk_building_ip');

        // Các lỗi về not found
        if ($e instanceof MethodNotAllowedHttpException
            || $e instanceof RouteNotFoundException
            || $e instanceof NotFoundHttpException
        ) {
            if (!str_contains($userAgent, 'GHTK-browser') && !in_array(getIp(), getEachIpInRange($ipRangesSecurity))) {
                GchatSendMessageJob::dispatch(config('gchat.alert_404_channel'), $mesError);
            }

            return;
        }

        // Các lỗi về Rate limit
        if ($e instanceof ThrottleRequestsException) {
            GchatSendMessageJob::dispatch(config('gchat.alert_rate_limit_channel'), $mesError);

            return;
        }
        Log::info(5);

        logger()->error($e);

        Log::info(6);


        // Các lỗi về DB
        if ($e instanceof \PDOException) {
            GchatSendMessageJob::dispatch(config('gchat.alert_db_channel'), $mesError);

            return;
        }

        // Các lỗi khi dùng GuzzleHttp call ra bên ngoài
        if ($e instanceof ConnectException || $e instanceof ConnectionException) {
            GchatSendMessageJob::dispatch(config('gchat.alert_http_channel'), $mesError);

            return;
        }

        GchatSendMessageJob::dispatch(config('gchat.alert_common_channel'), $mesError);

        parent::report($e);
    }

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->renderable(function (ThrottleRequestsException $e) {
            return response_error(AppErrorCodes::CODE_1006, $e->getMessage());
        });

        $this->renderable(function (NotFoundHttpException $e) {
            return response_error(AppErrorCodes::CODE_1104, $e->getMessage());
        });

        $this->renderable(function (MethodNotAllowedHttpException $e) {
            return response_error(AppErrorCodes::CODE_1104, $e->getMessage());
        });

        $this->renderable(function (ErrorCodeException $e) {
            return response_error($e->getCode(), $e->getMessage());
        });

        $this->renderable(function (UnauthorizedException $e) {
            return response_error($e->getCode(), $e->getMessage());
        });

        $this->renderable(function (ValidationException $e) {
            $e->status = 200;
        });
    }
}
