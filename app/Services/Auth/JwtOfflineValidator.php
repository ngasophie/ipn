<?php

namespace App\Services\Auth;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Jose\Component\Checker;
use Jose\Component\Checker\AlgorithmChecker;
use Jose\Component\Checker\ClaimCheckerManager;
use Jose\Component\Checker\HeaderCheckerManager;
use Jose\Component\Core\AlgorithmManager;
use Jose\Component\Core\JWKSet;
use Jose\Component\Core\JWT;
use Jose\Component\Signature\Algorithm\ES256;
use Jose\Component\Signature\Algorithm\HS256;
use Jose\Component\Signature\JWSLoader;
use Jose\Component\Signature\JWSTokenSupport;
use Jose\Component\Signature\JWSVerifier;
use Jose\Component\Signature\Serializer\CompactSerializer;
use Jose\Component\Signature\Serializer\JWSSerializerManager;

/***
 * Class JwtOfflineValidator
 *
 */
class JwtOfflineValidator
{
    private ClaimCheckerManager $_claimChecker;
    private HeaderCheckerManager $_headerChecker;
    private const CACHE_IAM_KEY = 'cache_get_list_iam_key';


    private const TIMEOUT_LIMIT = 15;
    protected JWT $_jws;
    protected JWSLoader $_loader;
    protected JWKSet $_jwkSet;

    /***
     * Get key from vault
     *
     * @throws Exception
     */
    private function getKeys()
    {
        if (Cache::has(self::CACHE_IAM_KEY)) {
            return Cache::get(self::CACHE_IAM_KEY);
        }
        $response = Http::timeout(self::TIMEOUT_LIMIT)->get(config('iam.api.authUrl') . AuthService::API_GET_LIST_KEYS);
        $jsonBody = json_decode($response, true);
        $jwks     = $jsonBody['data'] ?? null;
        if (null == $jwks) {
            throw new \Exception('Keys not found');
        }

        $jwkSet = JWKSet::createFromKeyData($jwks);
        Cache::put(self::CACHE_IAM_KEY, $jwkSet, now()->addDay());

        return $jwkSet;
    }

    /**
     * @param mixed $aud
     *
     * @throws \Exception
     */
    public function __construct($aud = 'auth')
    {
        $this->_jwkSet = $this->getKeys();

        $claimCheckerManager = new ClaimCheckerManager(
            [
                new Checker\IssuedAtChecker(),
                new Checker\NotBeforeChecker(),
                new Checker\ExpirationTimeChecker(),
                new \App\Services\Auth\AudienceChecker($aud),
            ]
        );
        // Header checker
        $headerCheckerManager = new HeaderCheckerManager(
            [
                new AlgorithmChecker(['HS256', 'ES256']),
                // We want to verify that the header "alg" (algorithm)
                // is present and contains "HS256"
            ],
            [
                new JWSTokenSupport(), // Adds JWS token type support
            ]
        );

        $algorithmManager = new AlgorithmManager([
            new HS256(),
            new ES256(),
        ]);

        // We instantiate our JWS Verifier.
        $jwsVerifier = new JWSVerifier(
            $algorithmManager
        );

        $serializerManager = new JWSSerializerManager([
            new CompactSerializer(),
        ]);

        $jwsLoader = new JWSLoader(
            $serializerManager,
            $jwsVerifier,
            $headerCheckerManager
        );

        $this->_loader        = $jwsLoader;
        $this->_claimChecker  = $claimCheckerManager;
        $this->_headerChecker = $headerCheckerManager;
    }

    /***
     * Validate jwt use jwk set
     *
     * @param $token
     * @param false $throw True: if key invalid, it will throw an exception, False: if key invalid, it return the
     *                           error message
     * @return bool|string True if key is validated, otherwise return the error message
     * @throws Exception
     */
    public function validateToken($token, bool $throw = true)
    {
        try {
            $serializerManager = new JWSSerializerManager([
                new CompactSerializer(),
            ]);

            $this->_jws = $serializerManager->unserialize($token);

            $this->_headerChecker->check($this->_jws, 0);
            $claims = json_decode($this->_jws->getPayload(), true);
            $this->_claimChecker->check($claims);
            $signature = 0;
            $this->_loader->loadAndVerifyWithKeySet($token, $this->_jwkSet, $signature);
        } catch (\Exception $e) {
            if ($throw) {
                throw $e;
            }
            Log::error($e);

            return false;
        }

        return true;
    }

    /***
     * validateTokenByScope jwt use jwk set
     *
     * @param $token
     * @param array $scopes
     * @param false $throw True: if key invalid, it will throw an exception, False: if key invalid, it return the
     *                           error message
     * @return bool|string True if key is validated, otherwise return the error message
     * @throws Exception
     */
    public function validateTokenByScope($token, $scopes = [], bool $throw = true)
    {
        try {
            $serializerManager = new JWSSerializerManager([
                new CompactSerializer(),
            ]);

            $this->_jws = $serializerManager->unserialize($token);
            $this->_headerChecker->check($this->_jws, 0);

            $claims = json_decode($this->_jws->getPayload(), true);

            $claimCheckerManager = new ClaimCheckerManager(
                [
                    new Checker\IssuedAtChecker(),
                    new Checker\NotBeforeChecker(),
                    new Checker\ExpirationTimeChecker(),
                ]
            );
            $this->_claimChecker = $claimCheckerManager;
            $this->_claimChecker->check($claims);

            $listScopeByToken = $claims['scp'];
            foreach ($scopes as $scope) {
                if (!in_array($scope, $listScopeByToken)) {
                    return false;
                }
            }

            $signature = 0;
            $this->_loader->loadAndVerifyWithKeySet($token, $this->_jwkSet, $signature);
        } catch (\Exception $e) {
            if ($throw) {
                throw $e;
            }
            Log::error($e);

            return false;
        }

        return true;
    }
}
