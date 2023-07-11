<?php

namespace Module\Recruitment\Supports\Enums;

enum Relationship: string
{
    case GRANDFATHER   = 'grandfather';
    case GRANDMA       = 'grandma';
    case DAD           = 'dad';
    case MOM           = 'mom';
    case WIFE          = 'wife';
    case HUSBAND       = 'husband';
    case OLDER_BROTHER = 'older_brother';
    case OLDER_SISTER  = 'older_sister';
    case YOUNGER       = 'younger';
    case FRIEND        = 'friend';
    case RELATIVE      = 'ralative';

    public function label(): string
    {
        return match ($this) {
            self::GRANDFATHER   => 'Ông',
            self::GRANDMA       => 'Bà',
            self::DAD           => 'Bố',
            self::MOM           => 'Mẹ',
            self::WIFE          => 'Vợ',
            self::HUSBAND       => 'Chồng',
            self::OLDER_BROTHER => 'Anh',
            self::OLDER_SISTER  => 'Chị',
            self::YOUNGER       => 'Em',
            self::FRIEND        => 'Bạn bè',
            self::RELATIVE      => 'Họ hàng',
        };
    }
}
