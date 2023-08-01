<?php

namespace App\Services\Auth;

use App\Contracts\ErpUserService;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Service Authenticate (id.ghtk.vn).
 *
 * Class AuthService
 */
class AuthService
{
    /**
     * @var ErpUserService
     */
    protected $userService;

    public const API_GET_AUTH_ACCESS_TOKEN_V1 = '/api/v1/oauth2/token';
    public const API_GET_USER_INFO            = '/api/v1/oauth2/userinfo';
    public const API_INTROSPECT               = '/api/v1/oauth2/introspect';
    public const API_REVOKE_TOKEN_V1          = '/api/v1/oauth2/revoke';
    public const API_LOGOUT                   = '/api/v1/logout';
    public const API_GET_LIST_KEYS            = '/api/v1/oauth2/keys';
    public const API_ACCESS_USER              = '/api/v1/public/accounts';

    public const SCOPES                       = [
        'api_post_deposit' => [
            'erp:hrm-policy.deposit.write'
        ]
    ];

    public const CALL_ID_API_TIMEOUT          = 10;
    public const INTERNAL_PROFILE_TYPE        = [
        'staff',
        'external',
    ];

    private $host;
    private $client;
    private $clientId;
    private $clientSecret;

    public function __construct(ErpUserService $userService)
    {
        $this->userService    = $userService;
        $this->host           = config('iam.api.authUrl');
        $this->clientId       = config('iam.api.clientId');
        $this->clientSecret   = config('iam.api.clientSecret');
        $this->client         = new Client([
            'headers'    => [
                'Content-Type' => 'application/json',
            ],
            'exceptions' => false,
        ]);
    }

    public function getAuthorizeUrl()
    {
        $redirectUri = config('iam.api.callback');

        return $this->host . "/api/v1/oauth2/authorize?state=123&client_id={$this->clientId}&redirect_uri={$redirectUri}&scope=offline_access%20openid&response_type=code&response_mode=query";
    }

    public function getUserInfo($accessToken)
    {
        $url  = $this->host . self::API_GET_USER_INFO;
        try {
            $response = $this->client->request('GET', $url, [
                'headers'         => [
                    'authorization' => 'Bearer ' . $accessToken,
                ],
                'query'           => [
                    'scope' => 'openid',
                ],
                'timeout'         => self::CALL_ID_API_TIMEOUT, // Response timeout
                'connect_timeout' => self::CALL_ID_API_TIMEOUT, // Connection timeout
            ]);

            $responseBody = $response->getBody()->getContents();
            $responseData = json_decode($responseBody, true);
            $success      = $responseData['success'] ?? null;
            if (!$success) {
                Log::error('Line 91 Error when get userInfo : ' . $responseBody);

                return null;
            }

            $user = $responseData['data'];
            if (isset($user['profile_type']) && in_array($user['profile_type'], self::INTERNAL_PROFILE_TYPE)) {
                return $user;
            }

            Log::error('Line 100 Error when get userInfo : ' . $responseBody);
        } catch (\Exception $e) {
            Log::warning(__CLASS__ . '.' . __FUNCTION__ . '> Error when get userInfo : ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Chỉ dùng cho app login.
     *
     * @param mixed $data
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Exception
     */
    public function loginIamWithCredential($data)
    {
        $url         = $this->host . self::API_GET_AUTH_ACCESS_TOKEN_V1;
        $result      = null;
        $form_params = [
            'grant_type' => 'password',
            'client_id'  => $this->clientId,
            'username'   => $data['username'],
            'password'   => $data['password'],
            'scope'      => 'offline_access',
        ];

        try {
            $response = $this->client->request('POST', $url, [
                'headers'     => [
                    'Content-Type'  => 'application/x-www-form-urlencoded',
                    'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
                ],
                'form_params' => $form_params,
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);
            $success      = $responseData['success'] ?? null;
            if (!$success) {
                return null;
            }

            $result = $responseData['data'];
        } catch (\Exception $e) {
            Log::error(__CLASS__ . '.' . __FUNCTION__ . '> Error when get login Iam With Credential : ' . $e);
            throw $e;
        }

        return $result;
    }

    /**
     * @param $iam [
     *   "sub"=>"",
     *   "fullname"=>"",
     *   "profile_type"=>"staff",
     *   "primary_email"=>"foo@ghtk.co",
     *   "primary_phone"=>"",
     *   "address"=>[],
     *   "roles"=>["USER","DEV"],
     *   "username"=>"foo"
     *   ]
     *
     * @return bool
     */
    public function loginByIam($iam)
    {
        $user = $this->userService->getUserInfoByUsername($iam['username']);
        if ($user) {
            Auth::login($user);

            return true;
        }

        return false;
    }

    /**
     * @param mixed $username
     *
     * @return bool
     */
    public function loginByUsername($username)
    {
        $user = $this->userService->getUserInfoByUsername($username);
        if ($user) {
            Auth::login($user);

            return true;
        }

        return false;
    }

    /**
     * Đẩy password mới sang bên ID.
     *
     * @param string $iamId
     * @param string $password
     *
     * @return bool
     */
    public function changePass($iamId, $password)
    {
        $data = [
            'password'      => $password,
            'password_type' => 'cakephp-sha1',
        ];

        try {
            $response = $this->client->request('PUT', $this->host . self::API_ACCESS_USER . '/' . $iamId . '/change-pass', $data);

            $responseData = json_decode($response->getBody()->getContents(), true);
            $success      = $responseData['success'] ?? null;
            if (!$success) {
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            report($e);
        }

        return false;
    }

    /**
     * Check access token.
     *
     * @return bool
     */
    public function verifyToken(string $token = '')
    {
        if ('offline' == config('iam.validator')) {
            $checkToken = app(JwtOfflineValidator::class);
        } else {
            $checkToken = app(JwtOnlineValidator::class);
        }

        return $checkToken->validateToken($token);
    }

    /**
     * Check access token.
     *
     * @param array $scopes
     *
     * @return bool
     */
    public function verifyTokenByScope(string $token = '', $scopes = [])
    {
        $checkToken = app(JwtOfflineValidator::class);

        return $checkToken->validateTokenByScope($token, $scopes);
    }

    public function revokeToken($accessToken = null)
    {
        if (empty($accessToken)) {
            $accessToken = $this->getCurrentAccessToken();
        }
        if (empty($accessToken)) {
            return true;
        }
        $url      = $this->host . self::API_REVOKE_TOKEN_V1;
        $response = $this->client->request('POST', $url, [
            'auth'        => [$this->clientId, $this->clientSecret],
            'form_params' => [
                'token'           => $accessToken,
                'token_type_hint' => 'access_token',
            ],
        ]);

        $statusCode   = $response->getStatusCode();
        $responseData = json_decode($response->getBody()->getContents(), true);
        $success      = $responseData['success'] ?? null;
        if (!$success) {
            return false;
        }

        return true;
    }

    public function verifyGchatToken($accessToken)
    {
        if (!$accessToken || 'null' == $accessToken) {
            return null;
        }

        $response = $this->client->request(
            'GET',
            config('gchat.host') . '/api/v3/auth/access_token',
            [
                'headers' => [
                    'Authorization' => 'Bearer '. $accessToken,
                    'apptype'       => 'web',
                    'authority'     => config('app.url'),
                ],
            ]
        );

        $responseData = json_decode($response->getBody()->getContents(), true);
        $isSuccess    = $responseData['success'] ?? false;

        return $isSuccess ? $responseData : null;
    }

    public function getLogoutUrl()
    {
        $redirectUri = config('iam.idUrl');

        return $redirectUri . '/sign-out?continue='. $this->getUrlAfterLogin();
    }

    public function getUrlAfterLogin()
    {
        return config('URL.admin');
    }
}
