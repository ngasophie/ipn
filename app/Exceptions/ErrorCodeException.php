<?php

namespace App\Exceptions;

use App\Support\AppErrorMessages;
use App\Support\Constants\AppErrorCodes;

class ErrorCodeException extends \Exception
{
    /**
     * ErrorCodeException là một Exception chung dùng để xử lý các mã lỗi được định nghĩa trong AppErrorCodes.
     * Các error đã định nghĩa trong AppErrorCodes không cần lưu error log và có thể thông báo lỗi trực tiếp cho
     * người dùng theo message đã được đinh nghĩa.
     */
    public function __construct(string $message = '', int $code = 0, \Throwable|null $previous = null)
    {
        // Nếu code không tồn tại trong danh sách các code đã định nghĩa thì set mặc định code 1000
        if (!in_array($code, AppErrorCodes::ALL_CODES())) {
            $code = AppErrorCodes::CODE_1000;
        }

        if (empty($message)) {
            $message = AppErrorMessages::getErrorMessage($code);
        }

        parent::__construct($message, $code, $previous);
    }
}
