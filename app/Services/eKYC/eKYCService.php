<?php

namespace App\Services\eKYC;

use App\Contracts\eKYCService as eKYCServiceContract;
use App\Models\Erp\ErpUser;
use App\Services\GhtkIdAuth\GhtkIdAuthService;
use App\Services\Http\HttpClientService;
use Illuminate\Http\Client\Response;

/**
 * Documentation: https://git.ghtk.vn/e-kyc/document/-/blob/master/e-kyc.
 */
class eKYCService extends HttpClientService implements eKYCServiceContract
{
    protected string $host;

    public static array $notLoggingErrors = [
        'data.not.found.error',
        'no.update.action',
    ];

    public const SCOPE_ERP_EKYC       = 'erp_ekyc';
    public const SCOPE_ADMIN_ERP_EKYC = 'admin_erp_ekyc';
    protected string $serviceScope    = self::SCOPE_ERP_EKYC;

    public const MESSAGE_WRAP = [
        'internal.server.error'             => 'Lỗi hệ thống, vui lòng liên hệ IT để được hỗ trợ!',
        'duplicate.error'                   => 'Trùng lặp dữ liệu với tài khoản đã kích hoạt trên hệ thống. Vui lòng liên hệ với HR để kiểm tra lại.',
        'unauthorized'                      => 'Không thể xác thực thông tin. Vui lòng liên hệ HR để được hỗ trợ.',
        'not.eligible.ekyc.status'          => 'Thông tin định danh điện tử đang chờ xác thực. Vui lòng liên hệ HR để được hỗ trợ.',
        'not.eligible.ekyc.confirm.matched' => 'Thông tin định danh điện tử đã được xác thực bởi HR/Quản lý.',
        'confirmed.ekyc.profile'            => 'Hồ sơ định danh điện tử đã được xác nhận trước đó. Vui lòng kiểm tra lại.',
        'cannot.change.id.card'             => 'Không thể thay đổi số CMND/CCCD',
        'invalid.client'                    => null,
        'not.found.card.data.user.input'    => null,
        'ekyc.not.existed'                  => null,
        'ineligible.iam.client.id'          => null,
        'url.not.valid'                     => null,
        'call.gs.error'                     => null,
        'image.type.invalid'                => null,
        'not.supported.method'              => null,
        'delete.ekyc.fail'                  => null,
        'too.large.ekyc.list'               => null,
        'not.found.ekyc.card.detail'        => null,
        'existed.force.update.record'       => null,
    ];

    public const MESSAGE_SUBSTITUTE = [
        'existed.ekyc.profile' => [
            'Ekyc profile đã tồn tại, ekycId:',
            'Hồ sơ định danh điện tử đã tồn tại trên hệ thống, Ekyc ID:',
        ],
    ];

    public function __construct()
    {
        $this->host = config('services.ekyc.domain');

        $options = ['throw' => false];
        parent::__construct($options);
    }

    public function pendingRequest($option = [])
    {
        if (empty($this->serviceScope)) {
            throw new \BadFunctionCallException('$serviceScope must be set!');
        }

        $this->options['token'] = GhtkIdAuthService::authenticateErp($this->serviceScope);

        $this->options['header']['x-user-id'] = auth()->id() ?? ErpUser::SYSTEM_ADMIN;

        parent::pendingRequest();
    }

    /**
     * @param bool $always save logs always, even if request success
     */
    public function saveErrorLogIfFailed(bool $always = false): void
    {
        if (!$always && in_array(static::$notLoggingErrors, $this->response->json('error_code'))) {
            return;
        }

        if (!$always && $this->response->json('success')) {
            return;
        }

        static::saveLog();
    }

    public function formatErrorMessage()
    {
        $errorCode = $this->response->json('error_code');
        $message   = $this->response->json('message');

        if (isset(static::MESSAGE_WRAP[$errorCode])) {
            $message = static::MESSAGE_WRAP[$errorCode];
        }

        if (isset(static::MESSAGE_SUBSTITUTE[$errorCode])) {
            $message = str_replace(static::MESSAGE_SUBSTITUTE[$errorCode][0], static::MESSAGE_SUBSTITUTE[$errorCode][1], $message);
        }

        return $message;
    }

    /**
     * Lấy thông tin ekyc profile.
     *
     * @return null|Response
     */
    public function getEkycProfile(string $ekycId)
    {
        $url                = $this->host . "/api/v3/ekyc-profile/$ekycId";
        $this->serviceScope = static::SCOPE_ERP_EKYC;

        return $this->call('GET', $url);
    }

    /**
     * Tạo ekyc profile.
     *
     * @param string $frontCardImage link gs file ảnh CMND/CCCD mặt trước
     * @param string $backCardImage link gs file ảnh CMND/CCCD mặt sau
     *
     * @return null|Response
     */
    public function createEkycProfile(string $phoneNumber, string $frontCardImage, string $backCardImage)
    {
        $this->serviceScope = static::SCOPE_ERP_EKYC;
        $url                = $this->host . '/api/v3/ekyc-profile';
        $options            = [
            'header'      => ['client_code' => 'ERP'],
            'body_format' => 'json',
        ];

        $data = [
            'phone_number' => $phoneNumber,
            'card_images'  => [
                [
                    'url'         => $frontCardImage,
                    'image_order' => 1,
                ],
                [
                    'url'         => $backCardImage,
                    'image_order' => 2,
                ],
            ],
        ];

        return $this->call('POST', $url, $data, $options);
    }

    /**
     * Upload face liveness.
     *
     * @return null|Response
     */
    public function sendFaceLiveness(int|string $userId, string $ekycId, array $images)
    {
        $this->serviceScope = static::SCOPE_ERP_EKYC;
        $url                = $this->host . "/api/v1/ekyc/$ekycId/face-liveness";
        $options            = ['body_format' => 'json'];

        $data = [
            'user_id' => $userId,
            'images'  => $images,
        ];

        return $this->call('POST', $url, $data, $options);
    }

    /**
     * Xác nhận thông tin CMND/CCCD.
     *
     * @return null|Response
     */
    public function confirmCardData(string $ekycId, array $cardData)
    {
        $this->serviceScope = static::SCOPE_ERP_EKYC;
        $url                = $this->host . '/api/v3/confirm-card-data';
        $options            = ['body_format' => 'json'];

        $data = [
            'ekyc_id'   => $ekycId,
            'card_data' => $cardData,
        ];

        return $this->call('POST', $url, $data, $options);
    }

    /**
     * Detect ảnh cmnd/cccd.
     *
     * @return null|Response
     */
    public function detectIDCardImages(int|string $userId, array $imageUrls)
    {
        $this->serviceScope = static::SCOPE_ERP_EKYC;
        $url                = $this->host . '/v1/ocr-card';
        $options            = ['body_format' => 'json'];

        $data = [
            'user_id'    => $userId,
            'image_urls' => array_filter($imageUrls),
        ];

        return $this->call('POST', $url, $data, $options);
    }
}
