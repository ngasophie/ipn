<?php

namespace Module\Recruitment\Supports\Enums;

enum CandidateMaritalStatus: string
{
    case REMARRIED = 'remarried';
    case DIVORCED  = 'divorced';
    case SINGLE    = 'single';
    case MARRIED   = 'married';

    public function label(): string
    {
        return match ($this) {
            self::SINGLE    => 'Độc thân',
            self::MARRIED   => 'Đã kết hôn',
            self::DIVORCED  => 'Ly hôn',
            self::REMARRIED => 'Tái hôn',
        };
    }
}
