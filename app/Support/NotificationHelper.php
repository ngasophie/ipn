<?php

namespace App\Support;

use Core\Base\Jobs\PushNotificationJob;
use Illuminate\Support\Facades\Auth;

class NotificationHelper
{
    public const PRIORITY_NORMAL = 'normal';
    public const PRIORITY_HIGH   = 'high';

    public const TYPE_LOGOUT                     = -1;
    public const TYPE_UPDATE_APP                 = 0;
    public const TYPE_PICKUP                     = 1;
    public const TYPE_DELIVERY                   = 2;
    public const TYPE_RETURN                     = 3;
    public const TYPE_NOTIFICATION               = 20;
    public const TYPE_MESSAGE_NOTIFICATION       = 21;
    public const TYPE_BREAK_NOTIFICATION         = 22;
    public const TYPE_ISSUE_UPDATED              = 23;
    public const TYPE_COD_GET_PICKUP_BILL        = 24;
    public const TYPE_OPERATOR_CONFIRM_PICKUP    = 25;
    public const TYPE_CASHIER_CONFIRM_PAYMENT    = 26;
    public const TYPE_COD_GET_PAYMENT_BILL       = 27;
    public const TYPE_CASHIER_CONFIRM_PREPAYMENT = 28;
    public const TYPE_COD_GET_PREPAYMENT_BILL    = 29;
    public const TYPE_CHECKIN                    = 30;
    public const TYPE_SOS                        = 31;
    public const TYPE_EVALUATION                 = 32; // Khi đánh giá nhân viên
    public const TYPE_ORDER_NOTIFICATION         = 33; // Khi thao tác với đề xuất của nhân viên

    /**
     * @param int    $notification_type loại noti
     * @param int    $target_user_id    user_id người nhận noti
     * @param string $subject           title noti
     * @param string $content           nội dung noti
     * @param array  $addition          extra data
     *
     * @return void
     */
    public static function sendNotify($notification_type, $target_user_id, $subject, $content, $addition)
    {
        $data = [
            'type'            => $notification_type,
            'user_id'         => $target_user_id,
            'subject'         => $subject,
            'content'         => $content,
            'addition'        => json_encode($addition),
            'created_user_id' => Auth::id(),
        ];
        $job        = new PushNotificationJob($data);
        dispatch($job)->onQueue('{notification}');
    }
}
