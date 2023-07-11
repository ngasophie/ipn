<?php

namespace App\Services\Gchat;

use App\Services\ExternalServices\ExternalService;
use App\Support\Constants\AppErrorCodes;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class GchatService extends ExternalService
{
    protected const GCHAT_CHANNEL_PATH = '/api/v3/channels';
    protected const GCHAT_MESSAGE_PATH = '/api/v3/messages';

    protected static $SERVICE_URL     = '';
    protected static $header          = [];
    protected static $method          = 'POST';
    protected static $params          = [];
    protected static $request         = [];
    protected static $microservice    = [];
    protected static $redisServiceKey = '';
    protected static $auth            = [];

    public static int $RETRY_LIMIT = 2;
    public static int $TIMEOUT     = 15;

    public const CHANNEL_TYPE_GROUP    = 'group';
    public const CHANNEL_TYPE_SOS      = 'sos_me';
    public const CHANNEL_TYPE_TRAINING = 'training';

    public const CHANNEL_MODE_INTERNAL = 'internal';
    public const CHANNEL_MODE_SOS_ME   = 'sos_me';

    public const GROUP_ID_RECRUITMENT = 'hr-recruitment';

    public const TAG_ID_REGION_HN   = 1;
    public const TAG_ID_REGION_HCM  = 126;
    public const TAG_ID_REGION_MT   = 20;
    public const TAG_ID_REGION_MB   = 10;
    public const TAG_ID_REGION_MN   = 30;

    // Tag id gchat
    public const TAG_ID_SOS_ME            = 936720;
    public const TAG_ID_INQUIRIES_WITH_HR = 1110807;

    public const KEY_GET_TAG_POSITION = 'emp_positions';
    public const KEY_GET_TAG_REGION   = 'region';
    public const KEY_GET_TAG_PROVINCE = 'province';
    public const KEY_GET_TAG_STATION  = 'station';
    public const KEYS_GET_TAG_IDS     = [
        self::KEY_GET_TAG_POSITION, self::KEY_GET_TAG_STATION, self::KEY_GET_TAG_REGION, self::KEY_GET_TAG_PROVINCE,
    ];

    public const CHAT_URL = [
        'get_access_token' => [ // api xác thực tài khoản + lấy token để call dịch vụ bên Gchat
            'api'    => '/api/v3/auth/access_token',
            'method' => 'POST',
        ],
        'create_group'       => [ // api tạo channel
            'api'    => self::GCHAT_CHANNEL_PATH,
            'method' => 'POST',
        ],
        'get_channel_info'       => [ // api tạo channel
            'api'    => self::GCHAT_CHANNEL_PATH . '/info',
            'method' => 'POST',
        ],
        'sync_user'  => [ // api tạo channel
            'api'    => '/api/v3/adm/users',
            'method' => 'POST',
        ],
        'send_message'       => [ // api gửi message
            'api'    => self::GCHAT_MESSAGE_PATH,
            'method' => 'POST',
        ],
        'get_message'        => [ // lấy message
            'api'    => self::GCHAT_MESSAGE_PATH,
            'method' => 'GET',
        ],
        'update_message'     => [ // api gửi message
            'api'    => self::GCHAT_MESSAGE_PATH,
            'method' => 'PUT',
        ],
        'detail_channel'     => [ // Lấy detail của các channel
            'api'    => self::GCHAT_CHANNEL_PATH . '/details',
            'method' => 'GET',
        ],
        'get_channel'        => [ // Lấy danh sách channel
            'api'    => self::GCHAT_CHANNEL_PATH,
            'method' => 'GET',
        ],
        'add_member'         => [ // Thêm user vào channel
            'api'    => '/api/v3/channel/members',
            'method' => 'POST',
        ],
        'get_user'           => [ // Lấy thông tin user
            'api'    => '/api/v3/auth/access_token',
            'method' => 'GET',
        ],
        'remove_user'        => [ // Xóa user khỏi channel
            'api'    => '/api/v3/channel/members',
            'method' => 'DELETE',
        ],
        'add_channel_tag'    => [ // Xóa user khỏi channel
            'api'    => '/api/v3/channel/tags',
            'method' => 'POST',
        ],
        'remove_channel_tag' => [ // Xóa user khỏi channel
            'api'    => '/api/v3/channel/tags',
            'method' => 'DELETE',
        ],
        'create_direct_chat' => [ // Tạo box chat trực tiếp
            'api'    => self::GCHAT_CHANNEL_PATH,
            'method' => 'POST',
        ],
        'get_tag' => [ // Lấy tags id
            'api'    => '/api/v3/tags',
            'method' => 'GET',
        ],
    ];

    public const GCHAT_ENDPOINT_V31 = [
        'get_channel'        => [ // Lấy danh sách thông tin channel kèm last_message
            'api'    => '/api/v31/channels',
            'method' => 'GET',
        ],
    ];

    /**
     *  GchatService constructor.
     */
    public function __construct()
    {
    }

    public static function createChannelChatRecruitment($userId)
    {
        $host        = config('gchat.host');
        $uri         = self::CHAT_URL['get_channel_info']['api'];

        self::$SERVICE_URL = $host . $uri;

        self::$params = [
            'user_id'  => 'recruitment_' . $userId,
            'group_id' => self::GROUP_ID_RECRUITMENT,
        ];

        $response = Http::withToken(config('gchat.trust_key'))->timeout(self::$TIMEOUT)->retry(self::$RETRY_LIMIT, throw: false)->get(self::$SERVICE_URL, self::$params);

        self::saveErrorLogIfFailed($response);

        return $response;
    }

    public static function syncUserToGchat($userId, $fullName = null, $phone = null, $email = null)
    {
        $host        = config('gchat.host');
        $uri         = self::CHAT_URL['sync_user']['api'];

        self::$SERVICE_URL = $host . $uri;

        self::$params = [
            'user_key'  => 'recruitment_' . $userId,
            'fullname'  => $fullName,
            'tel'       => $phone,
            'email'     => $email,
        ];

        $response = Http::withToken(config('gchat.trust_key'))->timeout(self::$TIMEOUT)->retry(self::$RETRY_LIMIT, throw: false)->post(self::$SERVICE_URL, self::$params);

        self::saveErrorLogIfFailed($response);

        return $response;
    }

    /**
     * @param string      $name
     * @param array       $members
     * @param null|string $channelMode
     * @param null|string $channelType
     * @param null|string $source
     * @param null|string $accessToken
     *
     * @return PromiseInterface|Response
     */
    public static function createChannelChat($name, $members, $channelType = null, $channelMode = null, $source = null, $accessToken = null)
    {
        $host        = config('gchat.host');
        $uri         = self::CHAT_URL['create_group']['api'];
        $accessToken = $accessToken ?? config('gchat.trust_key');

        self::$SERVICE_URL = $host . $uri;

        $members = join(',', array_map(function ($v) {
            return 'user_' . $v;
        }, $members));

        self::$params = [
            'channel_name' => $name,
            'members'      => $members,
            'channel_type' => $channelType ?? self::CHANNEL_TYPE_GROUP,
            'channel_mode' => $channelMode ?? self::CHANNEL_MODE_INTERNAL,
        ];

        if (!empty($source)) {
            self::$params['source'] = $source;
        }

        $response = Http::withToken($accessToken)->timeout(self::$TIMEOUT)->retry(self::$RETRY_LIMIT, throw: false)->post(self::$SERVICE_URL, self::$params);

        self::saveErrorLogIfFailed($response);

        return $response;
    }

    /**
     * @param int    $channelId
     * @param string $message
     * @param string $desc
     * @param string $msgType
     * @param string $accessToken
     *
     * @return PromiseInterface|Response
     */
    public static function sendMessageToChannel($channelId, $message, $desc = '', $msgType = 'text', $accessToken = null, $attachments = [])
    {
        $host              = config('gchat.host');
        $uri               = self::CHAT_URL['send_message']['api'];
        $accessToken       = $accessToken ?? config('gchat.trust_key');
        self::$SERVICE_URL = $host . $uri;

        self::$params = [
            [
                'name'     => 'msg_type',
                'contents' => $msgType,
            ],
            [
                'name'     => 'channel_id',
                'contents' => $channelId,
            ],
            [
                'name'     => 'text',
                'contents' => $message,
            ],
        ];

        foreach ($attachments as $attachment) {
            self::$params[] = [
                'name'     => 'file_id[]',
                'contents' => $attachment,
            ];
        }

        if (!empty($desc)) {
            self::$params[] = [
                'name'     => 'desc',
                'contents' => is_array($desc) ? json_encode($desc, JSON_UNESCAPED_UNICODE) : $desc,
            ];
        }
        $response = Http::withToken($accessToken)->timeout(self::$TIMEOUT)->retry(self::$RETRY_LIMIT, throw: false)->bodyFormat('multipart')->post(self::$SERVICE_URL, self::$params);

        self::saveErrorLogIfFailed($response);

        return $response;
    }

    public static function addTagIdsToChannelId(array $tagIds, string $channelId): array
    {
        try {
            $host        = config('gchat.host');
            $uri         = self::CHAT_URL['add_channel_tag']['api'];

            self::$SERVICE_URL = $host . $uri;

            self::$params = [
                'channel_id' => $channelId,
                'tag_id'     => implode(',', $tagIds),
            ];

            $response = Http::withToken(config('gchat.trust_key'))->timeout(self::$TIMEOUT)->retry(self::$RETRY_LIMIT, throw: false)->post(self::$SERVICE_URL, self::$params);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $exception) {
            report($exception);

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_3001,
            ];
        }
    }

    public static function addMembersToGroupChat(array $userIds, int $channelId)
    {
        try {
            $host        = config('gchat.host');
            $uri         = self::CHAT_URL['add_member']['api'];

            self::$SERVICE_URL = $host . $uri;

            self::$params = [
                'channel_id' => $channelId,
                'members'    => implode(',', array_map(function ($userId) {
                    return 'user_' . $userId;
                }, $userIds)),
            ];

            $response = Http::withToken(config('gchat.trust_key'))
                ->timeout(self::$TIMEOUT)
                ->retry(self::$RETRY_LIMIT, throw: false)
                ->bodyFormat('form_params')
                ->post(self::$SERVICE_URL, self::$params);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $exception) {
            report($exception);

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_3002,
            ];
        }
    }

    public static function removeMembersToGroupChat(array $userIds, int $channelId)
    {
        try {
            $host        = config('gchat.host');
            $uri         = self::CHAT_URL['remove_user']['api'];

            self::$SERVICE_URL = $host . $uri;

            self::$params = [
                'channel_id' => $channelId,
                'members'    => implode(',', array_map(function ($userId) {
                    return 'user_' . $userId;
                }, $userIds)),
            ];

            $response = Http::withToken(config('gchat.trust_key'))->bodyFormat('form_params')->timeout(self::$TIMEOUT)->retry(self::$RETRY_LIMIT, throw: false)->delete(self::$SERVICE_URL, self::$params);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Throwable $exception) {
            report($exception);

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_3002,
            ];
        }
    }

    public static function getTagsStationProvinceRegion($stationId, $provinceId, $region)
    {
        try {
            self::$SERVICE_URL = config('gchat.host') . self::CHAT_URL['get_tag']['api'];
            self::$params      = [
                'group_ref' => "region_{$region},province_{$provinceId},station_{$stationId}",
            ];

            if (empty($accessToken)) {
                $accessToken = config('gchat.trust_key');
            }

            $response = Http::withToken($accessToken)
                ->timeout(self::$TIMEOUT)
                ->retry(self::$RETRY_LIMIT, throw: false)
                ->get(self::$SERVICE_URL, self::$params);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Exception $exception) {
            report($exception);

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_3001,
            ];
        }
    }

    public static function getTagsIdsByKeyValue($keyValues)
    {
        try {
            self::$SERVICE_URL = config('gchat.host') . self::CHAT_URL['get_tag']['api'];
            $groupRef          = '';
            foreach ($keyValues as $key => $value) {
                if (!in_array($key, self::KEYS_GET_TAG_IDS)) {
                    continue;
                }
                if (empty($groupRef)) {
                    $groupRef = $key . '_' . "{$value}";
                } else {
                    $groupRef = $groupRef . ',' . $key . '_' . "{$value}";
                }
            }
            if (empty($groupRef)) {
                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_2000,
                ];
            }

            self::$params      = [
                'group_ref' => $groupRef,
            ];

            if (empty($accessToken)) {
                $accessToken = config('gchat.trust_key');
            }

            $response = Http::withToken($accessToken)
                ->timeout(self::$TIMEOUT)
                ->retry(self::$RETRY_LIMIT, throw: false)
                ->get(self::$SERVICE_URL, self::$params);

            self::saveErrorLogIfFailed($response);

            return $response->json();
        } catch (\Exception $exception) {
            report($exception);

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_2000,
            ];
        }
    }

    public static function createChannelAndSendFirstMessage($accessToken, $members, $channelName, $description, $source = null, $channelMode = 'internal', string $channelType = 'group')
    {
        $response    = [
            'error' => true,
        ];
        if (!$accessToken) {
            $accessToken = config('gchat.trust_key');
        }
        // create group
        $responseCreateGroup = self::createChannelChat($channelName, $members, $channelType, $channelMode, $source, $accessToken);
        if (!$responseCreateGroup['success']) {
            $response['error_code'] = AppErrorCodes::CODE_3002;

            return $response;
        }

        $channelId = $responseCreateGroup['data']['channel_id'] ?? null;

        $responseSendMessage = self::sendMessageToChannel($channelId, $description, accessToken: $accessToken);
        if (!$responseSendMessage['success']) {
            $response['error_code'] = AppErrorCodes::CODE_3002;

            return $response;
        }

        return [
            'error'   => false,
            'data'    => $responseCreateGroup['data'],
        ];
    }

    public static function addChannelMembers(string $channelId, array $members, string $accessToken = null)
    {
        $host        = config('gchat.host');
        $uri         = self::CHAT_URL['add_member']['api'];
        $method      = self::CHAT_URL['add_member']['method'];
        $accessToken = $accessToken ?? config('gchat.trust_key');

        self::$SERVICE_URL = $host . $uri;

        $members = join(',', array_map(function ($v) {
            return 'user_' . $v;
        }, $members));

        self::$params = [
            'channel_id'   => $channelId,
            'members'      => $members,
        ];

        if (!empty($source)) {
            self::$params['source'] = $source;
        }

        $response = Http::withToken($accessToken)->timeout(self::$TIMEOUT)->retry(self::$RETRY_LIMIT, throw: false)->post(self::$SERVICE_URL, self::$params);

        self::saveErrorLogIfFailed($response);

        return $response;
    }

    public static function getChannelList(array $channelIds, string $accessToken = null)
    {
        self::$SERVICE_URL = config('gchat.host') . self::CHAT_URL['get_channel']['api'];

        self::$params = [
            'channel_id' => implode(',', $channelIds),
        ];

        if (empty($accessToken)) {
            $accessToken = config('gchat.trust_key');
        }

        $response = Http::withToken($accessToken)
            ->timeout(self::$TIMEOUT)
            ->retry(self::$RETRY_LIMIT, throw: false)
            ->get(self::$SERVICE_URL, self::$params);

        self::saveErrorLogIfFailed($response);

        return $response;
    }

    public static function getChannelList_V31(array $channelIds, string $accessToken = null)
    {
        self::$SERVICE_URL = config('gchat.host') . self::GCHAT_ENDPOINT_V31['get_channel']['api'];

        self::$params = [
            'channel_id' => implode(',', $channelIds),
        ];

        if (empty($accessToken)) {
            $accessToken = config('gchat.trust_key');
        }

        $response = Http::withToken($accessToken)
            ->timeout(self::$TIMEOUT)
            ->retry(self::$RETRY_LIMIT, throw: false)
            ->get(self::$SERVICE_URL, self::$params);

        self::saveErrorLogIfFailed($response);

        return $response;
    }
}
