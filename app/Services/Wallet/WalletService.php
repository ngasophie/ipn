<?php

namespace App\Services\Wallet;

use App\Services\ExternalServices\ExternalService;
use App\Services\GhtkIdAuth\GhtkIdAuthService;
use Illuminate\Support\Facades\Http;

class WalletService extends ExternalService
{
    public static int $TIMEOUT_LIMIT = 30; // seconds

    public function generateQR($data)
    {
        try {
            $host = config('services.wallet.domain');
            $endpoint = '/api/qr-bank/deposit';
            $url = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp('wallet'))
                ->timeout(self::$TIMEOUT_LIMIT)->post($url, $data);
            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

}
