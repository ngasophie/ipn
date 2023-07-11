<?php

namespace App\Support\Enums;

enum ErpEmpPositions: int
{
    case HEADHUNTED = 297;

    public function label(): string
    {
        return match ($this) {
            self::HEADHUNTED => 'Headhunted',
        };
    }
}
