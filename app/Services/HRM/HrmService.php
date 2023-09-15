<?php

namespace App\Services\HRM;

use App\Services\ExternalServices\ExternalService;
use App\Services\GhtkIdAuth\GhtkIdAuthService;
use Illuminate\Support\Facades\Http;

class HrmService extends ExternalService implements \App\Contracts\HrmService
{
    public static int $RETRY_LIMIT   = 2;
    public static int $TIMEOUT_LIMIT = 30; // seconds

    public const HRM_API = [
        'info-user-by-mp' => [
            'end_point' => '/erp/user/get-info-by-mp',
            'auth' => 'erp:user.read-direct',
            'method' => 'GET'
        ],
        'update-status-on-board' => [
            'end_point' => '/erp/staff-on-board/update-status',
            'auth' => 'erp:hrm.staff-on-board.write',
            'method' => 'POST'
        ],
        'update-deposit-by-rule' => [
            'end_point' => '/erp/deposit/update-deposit-by-rule',
            'auth' => 'erp:hrm.deposit.write',
            'method' => 'POST'
        ],
    ];

    public function getListDocument()
    {
        try {
            $host     = config('services.hrm-api.domain');
            $endpoint = '/erp/document/list';
            $url      = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp())
                ->withoutVerifying()
                ->get($url);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    /**
     * Lấy dánh sách dân tộc.
     *
     * @return array|mixed
     */
    public function getListEthnic()
    {
        try {
            $host     = config('services.hrm-api.domain');
            $endpoint = '/erp/ethnic/list';
            $url      = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp())
                ->timeout(static::$TIMEOUT_LIMIT)
                ->withoutVerifying()
                ->get($url);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    /**
     * Lấy dánh sách quốc tịch sử dụng trên hệ thống.
     *
     * @return array|mixed
     */
    public function getListNationality()
    {
        try {
            $host     = config('services.hrm-api.domain');
            $endpoint = '/erp/nationality/list';
            $url      = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp())
                ->timeout(static::$TIMEOUT_LIMIT)
                ->withoutVerifying()
                ->get($url);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public static function graphQl($query)
    {
        $host     = config('services.hrm-api.domain');
        $endpoint = '/graphql';
        $url      = $host . $endpoint;

        try {
            $data    = [
                'query' => $query,
            ];

            $response = Http::withToken(GhtkIdAuthService::authenticateErp('erp_graphql'))
                ->withoutVerifying()
                ->timeout(static::$TIMEOUT_LIMIT)
                ->asJson()
                ->post($url, $data);

            if (!$response->ok()) {
                static::saveErrorLogIfFailed($response);
            }

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public static function userCanPermission($userId, $permission)
    {
        $host     = config('services.hrm-api.domain');
        $url      = $host . '/external/permission/can';

        try {
            $data = [
                'user_id'    => $userId,
                'permission' => $permission,
            ];

            $response = Http::withToken(GhtkIdAuthService::authenticateErp('user-profile-read'))
                ->withoutVerifying()
                ->timeout(static::$TIMEOUT_LIMIT)
                ->get($url, $data);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public static function userCanAnyPermissions($userId, array $permissions)
    {
        $host     = config('services.hrm-api.domain');
        $url      = $host . '/external/permission/can-any';

        try {
            $data = [
                'user_id'     => $userId,
                'permissions' => $permissions,
            ];

            $response = Http::withToken(GhtkIdAuthService::authenticateErp('user-profile-read'))
                ->withoutVerifying()
                ->timeout(static::$TIMEOUT_LIMIT)
                ->get($url, $data);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public function getMasterProfileByPhone($phone)
    {
        try {
            $host     = config('services.hrm-api.domain');
            $endpoint = '/erp/external/getMpByPhone';
            $url      = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp())
                ->withoutVerifying()
                ->get($url, ['phone' => $phone]);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public function getPhoneByUserId($userId)
    {
        try {
            $host     = config('services.hrm-api.domain');
            $endpoint = '/external/users/get-phone';
            $url      = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp())
                ->withoutVerifying()
                ->get($url, ['user_id' => $userId]);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public function getEmpTeamManagedAreaOfUser($userId, $teamType, $groupType)
    {
        try {
            $host     = config('services.hrm-api.domain');
            $endpoint = '/external/emp-team/get-area-by-user';
            $url      = $host . $endpoint;

            $data = ['user_id' => $userId, 'team_type' => $teamType, 'group_type' => $groupType];

            $response = Http::withToken(GhtkIdAuthService::authenticateErp())->get($url, $data);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public function interactWithHrm($api, $params)
    {
        try {
            $host     = config('services.hrm-api.domain');
            $url      = $host . $api['end_point'];
            $request = Http::withToken(GhtkIdAuthService::authenticateErp($api['auth']))->timeout(self::$TIMEOUT_LIMIT)
                ->retry(self::$RETRY_LIMIT, 1000, throw: false);
            $response = match ($api['method']) {
                'GET' => $request->get($url, $params),
                'POST' => $request->post($url, $params),
                'PUT' => $request->put($url, $params),
                'DELETE' => $request->delete($url, $params)
            };

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public function createDepositHistory($data)
    {
        try {
            $host     = config('services.hrm-api.domain');
            $endpoint = '/erp/deposit/create-deposit-history';
            $url      = $host . $endpoint;
            $response = Http::withToken(GhtkIdAuthService::authenticateErp('deposit'))->timeout(30)->post($url, $data);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public function getInfoDepositByUser($data)
    {
        try {
            $host     = config('services.hrm-api.domain');
            $endpoint = '/erp/deposit/get-info-by-user';
            $url      = $host . $endpoint;

            $response = Http::withToken(GhtkIdAuthService::authenticateErp('deposit'))->timeout(30)->get($url, $data);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }
}
