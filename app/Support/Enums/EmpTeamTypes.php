<?php

namespace App\Support\Enums;

enum EmpTeamTypes: int
{
    case CSKH_B2C     = 1;
    case CSKH_2C2     = 2;
    case SALE         = 3;
    case SALE_PROCESS = 4;
    case HR           = 5;
    case BDH          = 6;
}
