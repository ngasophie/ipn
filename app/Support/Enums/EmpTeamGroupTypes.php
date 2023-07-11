<?php

namespace App\Support\Enums;

enum EmpTeamGroupTypes: string
{
    case NS = 'ns';
    case HC = 'hc';

    public function label(): string
    {
        return match ($this) {
            self::NS => 'Nhân sự',
            self::HC => 'Hành chính',
        };
    }
}
