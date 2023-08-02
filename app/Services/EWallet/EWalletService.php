<?php

namespace App\Services\EWallet;

use App\Services\ExternalServices\ExternalService;
use App\Services\GhtkIdAuth\GhtkIdAuthService;
use Illuminate\Support\Facades\Http;

class EWalletService extends ExternalService
{
    public static int $TIMEOUT_LIMIT = 30; // seconds

    public function generateQR()
    {
        try {
            $host = config('services.hrm-api.domain');
            $endpoint = '/erp/document/list';
            $url = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp())
                ->withoutVerifying()
                ->get($url);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

}
