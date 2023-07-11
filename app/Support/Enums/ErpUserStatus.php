<?php

namespace App\Support\Enums;

enum ErpUserStatus: int
{
    case ACTIVE    = 3;
    case SUSPENDED = 2;
    case INACTIVE  = 1;
}
