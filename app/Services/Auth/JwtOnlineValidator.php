<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Http;

class JwtOnlineValidator
{

    private const TIMEOUT_LIMIT = 15;
    /**
     * @param mixed $token
     *
     * @return bool
     */
    public function validateToken($token)
    {
        $verify = $this->getTokenIam($token);

        $data = $verify['data'] ?? [];
        if (empty($data)) {
            return false;
        }

        return $data['active'] ?? false;
    }

    /**
     * https://git.ghtk.vn/gmicro/iam/documents/-/blob/master/integrations/oidc.md#online-validation.
     *
     * @return null|\GuzzleHttp\Promise\PromiseInterface|\Illuminate\Http\Client\Response
     */
    protected function getTokenIam(string $token)
    {
        if (!$token) {
            return null;
        }
        $path               = AuthService::API_INTROSPECT;
        $domainAuth         = config('iam.api.authUrl');
        $clientId           = config('iam.api.clientId');
        $clientSecret       = config('iam.api.clientSecret');
        $header             = [
            'Content-Type'  => 'application/x-www-form-urlencoded',
            'Authorization' => 'Basic ' . base64_encode($clientId . ':' . $clientSecret),
        ];
        $params = [
            'token'           => $token,
            'token_type_hint' => 'access_token',
        ];

        return Http::asForm()->timeout(self::TIMEOUT_LIMIT)->withHeaders($header)->post($domainAuth . $path, $params);
    }
}
