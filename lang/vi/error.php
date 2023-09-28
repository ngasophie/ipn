<?php

use App\Support\Constants\AppErrorCodes;

return [
    AppErrorCodes::CODE_1000 => 'Có lỗi xảy ra, vui lòng liên hệ Admin!',
    AppErrorCodes::CODE_1001 => 'Missing Headers.',
    AppErrorCodes::CODE_1002 => 'Missing Parameters.',
    AppErrorCodes::CODE_1003 => 'Invalid offset or limit',
    AppErrorCodes::CODE_1005 => 'Invalid Timezone',
    AppErrorCodes::CODE_1006 => 'Bạn đã yêu cầu vượt quá giới hạn, vui lòng thử lại sau :retryAfter.',
    AppErrorCodes::CODE_1007 => 'Vui lòng cập nhật phiên bản mới nhất để sử dụng hết các tính năng của app.',
    AppErrorCodes::CODE_1009 => 'Yêu cầu bị trì hoãn.',
    AppErrorCodes::CODE_1010 => 'Không tồn tại link hoặc link đã hết hạn.',
    AppErrorCodes::CODE_1011 => 'Không có dữ liệu phù hợp.',

    AppErrorCodes::CODE_1100 => 'Unauthorized',
    AppErrorCodes::CODE_1101 => 'Bạn không có quyền truy cập hay thao tác với chức năng hoặc dữ liệu này.',
    AppErrorCodes::CODE_1102 => 'Unprocessable Entity',
    AppErrorCodes::CODE_1103 => 'Authentication Failed',
    AppErrorCodes::CODE_1104 => 'Không tìm thấy link truy cập.',
    AppErrorCodes::CODE_1106 => 'IP không có quyền truy cập.',
    AppErrorCodes::CODE_1110 => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ Nhân sự để được hỗ trợ',

    AppErrorCodes::CODE_4001 => 'User đã đóng đủ cọc.',
    AppErrorCodes::CODE_4002 => 'Có lỗi khi gọi dịch vụ Ví.',
    AppErrorCodes::CODE_4003 => 'Có lỗi khi gọi dịch vụ HRM.',

    AppErrorCodes::CODE_4005 => 'Không tồn tại bản ghi config cọc.',
    AppErrorCodes::CODE_4006 => 'Bộ phận không hợp lệ.',
    AppErrorCodes::CODE_4007 => 'Vị trí không hợp lệ.',
    AppErrorCodes::CODE_4008 => 'Loại hình làm việc không hợp lệ.',
    AppErrorCodes::CODE_4009 => 'Thành phố làm việc không hợp lệ.',
    AppErrorCodes::CODE_4010 => 'Kho làm việc không hợp lệ.',
    AppErrorCodes::CODE_4011 => 'Tồn tại bản ghi config cọc giống với config đang chỉnh sửa. Vui lòng thay đổi config'

];
