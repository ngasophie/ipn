<?php

namespace App\Support\Enums;

enum MasterProfileStatus: string
{
    case ACTIVE       = 'active';
    case NOT_VERIFIED = 'not_verified';
    case PAUSE        = 'pause';
    case DISABLE      = 'disable';
}
