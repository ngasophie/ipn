<?php

namespace App\Services\Ecom;

use App\Services\ExternalServices\ExternalService;
use App\Services\GhtkIdAuth\GhtkIdAuthService;
use App\Support\Constants\AppErrorCodes;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class EcomService extends ExternalService implements \App\Contracts\EcomService
{
    public static int $RETRY_LIMIT   = 2;
    public static int $TIMEOUT_LIMIT = 30; // seconds

    /**
     * Lấy các Thành phố/tỉnh thực tế trên bản đồ hành chính Việt Nam.
     *
     * @return array
     */
    public function getListProvince()
    {
        try {
            $host     = config('services.ecom.domain');
            $endpoint = '/admin/AdAddresses/getListRealProvince';
            $url      = $host . $endpoint;

            $response = Http::timeout(static::$TIMEOUT_LIMIT)
                ->withToken(GhtkIdAuthService::authenticateErp())
                ->withoutVerifying()
                ->get($url);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Exception $exception) {
            logger()->error($exception);

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_2001,
            ];
        }
    }

    /**
     * Lấy các quận/huyện thuộc tỉnh/thành phố thực tế trên bản đồ hành chính Việt Nam.
     *
     * @return array
     */
    public function getListDistrictByProvinceId(array $provinceIds)
    {
        try {
            $host     = config('services.ecom.domain');
            $endpoint = '/admin/AdAddresses/getListRealDistrictByProvinceId';
            $url      = $host . $endpoint;

            $response = Http::timeout(static::$TIMEOUT_LIMIT)
                ->withToken(GhtkIdAuthService::authenticateErp())
                ->withoutVerifying()
                ->get($url, ['provinceId' => $provinceIds]);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Exception $exception) {
            logger()->error($exception);

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_2001,
            ];
        }
    }

    /**
     * Lấy các xã/phường thuộc huyện thực tế trên bản đồ hành chính Việt Nam.
     *
     * @return array
     */
    public function getListSubDistrictByDistrictId(int $districtId)
    {
        try {
            $host     = config('services.ecom.domain');
            $endpoint = '/admin/AdAddresses/getListRealSubDistrictByDistrictId';
            $url      = $host . $endpoint;

            $response = Http::timeout(static::$TIMEOUT_LIMIT)
                ->withToken(GhtkIdAuthService::authenticateErp())
                ->get($url, ['districtId' => $districtId]);

            static::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Exception $exception) {
            logger()->error($exception);

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_2001,
            ];
        }
    }

    /**
     * @return null|PromiseInterface|Response
     */
    public function createMasterProfileAndUserAccount(array $data, $approvedBy)
    {
        try {
            $host = config('services.ecom.domain');
            $url  = $host . '/admin/AdMasterProfile/addProfileAndUserFromHrmUni';

            $data['approved_by'] = $approvedBy;

            $response = Http::withToken(request()->bearerToken())
                ->timeout(static::$TIMEOUT)
                ->post($url, $data);

            static::saveErrorLogIfFailed($response);

            return $response;
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }

    public function syncEkycProfileToERP($ekycId, $masterProfileId, $approvedBy, $userId = null)
    {
        try {
            $host = config('services.ecom.domain');
            $url  = $host . '/admin/AdProfiles/patchEkycData';

            $data['approved_by'] = $approvedBy;

            $data = [
                'ekyc_id'               => $ekycId,
                'master_profile_id'     => $masterProfileId,
                'approved_by'           => $approvedBy,
                'force_confirm_pending' => 0,
            ];

            if ($userId) {
                $data['confirm_by'] = $userId;
            }

            $token    = GhtkIdAuthService::authenticateErp('erp_patch_ekyc');
            $response = Http::withToken($token)
                ->timeout(static::$TIMEOUT_LIMIT)
                ->post($url, $data);

            static::saveErrorLogIfFailed($response);

            return $response;
        } catch (\Throwable $e) {
            return static::handleException($e);
        }
    }
}
