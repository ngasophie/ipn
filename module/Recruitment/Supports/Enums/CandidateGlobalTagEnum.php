<?php

namespace Module\Recruitment\Supports\Enums;

enum CandidateGlobalTagEnum: int
{
    case RECEIVED           = 1;
    case UNREACHABLE        = 2;
    case CANCEL_APPLICATION = 3;
    case MISSED_INTERVIEW   = 4;
    case FAILED_INTERVIEW   = 5;
    case DECLINE_OFFER      = 6;
    case MISMATCH           = 7;
    case FILLED             = 8;

    public function label(): string
    {
        return match ($this) {
            self::RECEIVED           => 'Đã tiếp nhận',
            self::UNREACHABLE        => 'Không liên hệ được',
            self::CANCEL_APPLICATION => 'Hủy ứng tuyển',
            self::MISSED_INTERVIEW   => 'Không đến phỏng vấn',
            self::FAILED_INTERVIEW   => 'Trượt phỏng vấn',
            self::DECLINE_OFFER      => 'Từ chối nhận việc',
            self::MISMATCH           => 'Không phù hợp',
            self::FILLED             => 'Đã tuyển đủ',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::RECEIVED           => 'Ứng viên đã được tiếp nhận',
            self::UNREACHABLE        => 'không liên hệ được với ứng viên',
            self::CANCEL_APPLICATION => 'Ứng viên hủy ứng tuyển',
            self::MISSED_INTERVIEW   => 'Ứng viên không đến phỏng vấn',
            self::FAILED_INTERVIEW   => 'Ứng viên bị trượt phỏng vấn',
            self::DECLINE_OFFER      => 'Ứng viên từ chối nhận việc',
            self::MISMATCH           => 'Ứng viên không phù hợp',
            self::FILLED             => 'Ứng viên phù hợp nhưng đã tuyển đủ',
        };
    }

    public function detail(): array
    {
        return [
            'id'          => $this->value,
            'name'        => $this->label(),
            'description' => $this->description(),
        ];
    }
}
