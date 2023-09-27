<?php

namespace App\Services\GhtkIdAuth;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GhtkIdAuthService
{
    protected static $SERVICE_URL     = '';
    protected static $header          = [];
    protected static $method          = 'POST';
    protected static $params          = [];
    protected static $request         = [];
    protected static $microservice    = [];
    protected static $redisServiceKey = '';
    protected static $auth            = [];

    private const TIMEOUT_LIMIT = 15;

    /**
     * GhtkIdAuthService constructor.
     */
    public function __construct()
    {
    }

    public static function authenticateErp($service = 'erp')
    {
        self::$redisServiceKey = 'sv_auth_' . $service;
        self::$microservice    = $service;
        $accessToken           = self::cacheTokenKey();
        if (!empty($accessToken)) {
            return $accessToken;
        }

        $dataAuth = self::callMicroserviceAuthErp();
        if ($dataAuth['success'] && !empty($dataAuth['data']['access_token'])) {
            $dataToken = $dataAuth['data'];
            self::writeAccessToken($dataToken['access_token'], $dataToken['expires_in']);

            return $dataToken['access_token'];
        }

        return '';
    }

    public static function cacheTokenKey()
    {
        return Cache::get(self::$redisServiceKey);
    }

    protected static function callMicroserviceAuthErp()
    {
        $domainAuth   = config('iam.api.authUrl');
        $clientId     = config('iam.api.clientId');
        $clientSecret = config('iam.api.clientSecret');

        self::$SERVICE_URL = $domainAuth . '/api/v1/clients/token';
        self::$auth        = [$clientId, $clientSecret]; // BASIC AUTH

        self::$params = [
            'scopes' => self::buildScopes(),
        ];

        return Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Basic ' . base64_encode($clientId . ':' . $clientSecret),
        ])->timeout(self::TIMEOUT_LIMIT)->post(static::$SERVICE_URL, self::$params);
    }

    public static function writeAccessToken($access_token, $expires_in)
    {
        Cache::put(self::$redisServiceKey, $access_token, $expires_in - 5 * 60); // 5 Minutes
    }

    protected static function buildScopes()
    {
        switch (self::$microservice) {
            case 'erp_graphql':
                $scopes = [
                    'erp:hrm.read-graphql',
                ];
                break;
            case 'user-profile-read':
                $scopes = [
                    'erp:user.read-direct',
                ];
                break;
            case 'deposit':
                $scopes = [
                    'erp:hrm.deposit.write',
                ];
                break;
            case 'eWallet':
                $scopes = [
                    'virtual-account:qr-deposit.read',
                ];
                break;
            default:
                $scopes = [];
        }

        return $scopes;
    }
}
