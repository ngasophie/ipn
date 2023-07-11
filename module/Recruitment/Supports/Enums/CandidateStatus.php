<?php

namespace Module\Recruitment\Supports\Enums;

enum CandidateStatus: string
{
    case CONTACT        = 'contact';
    case CONTACT_FAIL   = 'contact_fail';
    case CANCEL_RECRUIT = 'cancel_recruit';
    case RECEIVED       = 'received';
    case INTERVIEW      = 'interview';
    case SAVE_INFO      = 'saveinfo';
    case EXPECT_JOIN    = 'expect_join';
    case TAKE_JOB       = 'take_job';
    case REJECTED       = 'rejected';
    case REFUSED        = 'refused';

    public function label(): string
    {
        return match ($this) {
            self::CONTACT        => 'Cần liên hệ',
            self::CONTACT_FAIL   => 'Không liên hệ được',
            self::CANCEL_RECRUIT => 'Hủy ứng tuyển',
            self::RECEIVED       => 'Đã tiếp nhận',
            self::INTERVIEW      => 'Hẹn phỏng vấn',
            self::SAVE_INFO      => 'Lưu thông tin',
            self::EXPECT_JOIN    => 'Hẹn nhận việc', // Dự kiến nhận việc
            self::TAKE_JOB       => 'Đã nhận việc',
            self::REJECTED       => 'Từ chối',
            self::REFUSED        => 'Không nhận việc',
        };
    }
}
