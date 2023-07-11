<?php

namespace Module\Recruitment\Supports\Enums;

enum CandidateBoardStatus: string
{
    case NOT_SEEN         = 'not_seen'; // Chưa xem
    case SEEN             = 'seen'; // Đã xem
    case NOT_SCHEDULED    = 'not_scheduled'; // Chưa có lịch
    case SCHEDULED        = 'scheduled'; // Đã có lịch
    case INTERVIEWED      = 'interviewed'; // Đã PV
    case DONT_INTERVIEWED = 'dont_interviewed'; // Không đi pv
    case ADMITTED         = 'admitted'; // Trúng tuyển
    case REJECTED         = 'rejected'; // Không trúng tuyển
    case NOT_COMPLETED    = 'not_completed';
    case COMPLETED        = 'completed';
    case NOT_HAVE         = 'not_have';
    case HAVE             = 'have';

    public function label(): string
    {
        return match ($this) {
            self::NOT_SEEN         => 'Chưa xem',
            self::SEEN             => 'Đã xem',
            self::NOT_SCHEDULED    => 'Chưa có lịch',
            self::SCHEDULED        => 'Đã có lịch',
            self::INTERVIEWED      => 'Đã phỏng vấn',
            self::DONT_INTERVIEWED => 'Không đi phỏng vấn',
            self::ADMITTED         => 'Trúng tuyển',
            self::REJECTED         => 'Không trúng tuyển',
            self::NOT_COMPLETED    => 'Chưa hoàn thành',
            self::COMPLETED        => 'Đã hoàn thành',
            self::NOT_HAVE         => 'Chưa có',
            self::HAVE             => 'Đã có',
        };
    }
}
