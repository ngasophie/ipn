<?php

namespace App\Services\EWallet;

use App\Services\ExternalServices\ExternalService;
use App\Services\GhtkIdAuth\GhtkIdAuthService;
use Illuminate\Support\Facades\Http;

class EWalletService extends ExternalService
{
    public static int $TIMEOUT_LIMIT = 30; // seconds

    public function generateQR($data)
    {
        try {
            $host     = config('services.eWallet.domain');
            $endpoint = '/api/qr-bank/deposit';
            $url      = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp('eWallet'))
                ->timeout(self::$TIMEOUT_LIMIT)->post($url, $data);
            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }
}
