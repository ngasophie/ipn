<?php

namespace App\Support\Constants;

class AppErrorCodes
{
    /**
     * Get all error codes.
     */
    public static function ALL_CODES(bool $withConstName = false): array
    {
        // Lấy tất cả các constant của class
        $reflectionClass = new \ReflectionClass(static::class);
        $constants       = $reflectionClass->getConstants();

        // Chỉ lấy các constant bắt đầu bằng "CODE_"
        $constants = array_filter($constants, fn ($key) => \Str::startsWith($key, 'CODE_'), ARRAY_FILTER_USE_KEY);

        if ($withConstName) {
            // Trả về array với key là tên constant và value là code, ex: ['CODE_1000' => 1000, 'CODE_1001' => 1001, ...]
            return $constants;
        } else {
            // Chỉ trả về codes array, ex: [1000, 1001, ...]
            return array_values($constants);
        }
    }

    /**
     * 10XX: Main App Errors.
     */
    public const CODE_1000 = 1000; // App Server Error, please contact the admin
    public const CODE_1001 = 1001; // Missing Headers
    public const CODE_1002 = 1002; // Missing Parameters
    public const CODE_1003 = 1003; // Invalid offset or limit
    public const CODE_1004 = 1004; // Invalid Locale
    public const CODE_1005 = 1005; // Invalid Timezone
    public const CODE_1006 = 1006; // You exceeded the limit of requests per minute, Please try again after sometime.
    public const CODE_1007 = 1007; // App version
    public const CODE_1009 = 1009; // Request has been blocked
    public const CODE_1010 = 1010; // Không tồn tại link hoặc link đã hết hạn
    public const CODE_1011 = 1011; // Data not found

    /**
     * 11XX: Auth Errors.
     */
    public const CODE_1100 = 1100; // Unauthorized
    public const CODE_1101 = 1101; // Không có quyền truy cập
    public const CODE_1102 = 1102; // Unprocessable Entity
    public const CODE_1103 = 1103; // Authentication Failed
    public const CODE_1104 = 1104; // Not Found
    public const CODE_1106 = 1106; // This IP does not allow access
    public const CODE_1107 = 1107; // Token is empty
    public const CODE_1108 = 1108; // Token is invalid/expired
    public const CODE_1109 = 1109; // Gchat token invalid/expired

    public const CODE_1110 = 1110; // Account disable
    public const CODE_1111 = 1111; // Thiếu thông tin

    public const CODE_2000 = 2000; // Gặp lỗi khi call sang Gchat
    public const CODE_2001 = 2001; // Gặp lỗi khi call sang Ecom
    public const CODE_2003 = 2003; // Gặp lỗi khi call sang eKYC

    // Message code cho Gs, Gchat
    public const CODE_3000 = 3000; // Không upload được file lên gs
    public const CODE_3001 = 3001; // Không tạo được group chat
    public const CODE_3002 = 3002; // Có lỗi xảy ra khi call sang Gchat
    public const CODE_3003 = 3003; // Không thêm được user vào group chat

    public const CODE_4001 = 4001; // User đã đóng đủ cọc
    public const CODE_4002 = 4002; // Có lỗi khi gọi dịch vụ Ví
    public const CODE_4003 = 4003; // Có lỗi khi gọi dịch vụ HRM

    public const CODE_4005 = 4005; // Không tồn tại bản ghi config cọc
    public const CODE_4006 = 4006; // Bộ phận không hợp lệ
    public const CODE_4007 = 4007; // Vị trí không hợp lệ
    public const CODE_4008 = 4008; // Loại hình làm việc không hợp lệ
    public const CODE_4009 = 4009; // Thành phố làm việc không hợp lệ
    public const CODE_4010 = 4010; // Kho làm việc không hợp lệ
    public const CODE_4011 = 4011; // Tồn tại bản ghi config cọc giống với config đang chỉnh sửa. Vui lòng thay đổi config

    /* End Code cho API mobile */
    /**
     * @return string
     */
    public static function getErrorMessage($code, $params = [])
    {
        $message = 'Unknown';

        if (in_array($code, static::ALL_CODES())) {
            $getTransMessage = static::getErrorMessageTrans($code, $params);
            $message         = !empty($getTransMessage) ? $getTransMessage : $message;
        }

        return $message;
    }

    /**
     * @param array $params
     * @param mixed $code
     *
     * @return string
     */
    public static function getErrorMessageTrans($code, $params = [])
    {
        return __('error.' . $code, $params);
    }

    /**
     * Get all error codes with message.
     */
    public static function getErrors(bool $withMessage = true): array
    {
        if ($withMessage) {
            return collect(static::ALL_CODES())->mapWithKeys(function ($code) {
                return [$code => static::getErrorMessageTrans($code)];
            })->toArray();
        } else {
            return static::ALL_CODES();
        }
    }

}
