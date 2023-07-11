<?php

namespace Module\Recruitment\Supports\Enums;

/**
 * List Nơi cấp CCCD.
 */
enum PoiIdentityCard: int
{
    case CUC_CANH_SAT_DKQL_CU_TRU  = -1;
    case CUC_CANH_SAT_QLHC_VE_TTXH = -2;

    public function getName(): string
    {
        return match ($this) {
            self::CUC_CANH_SAT_DKQL_CU_TRU  => 'Cục Cảnh sát ĐKQL cư trú và DLQG về dân cư',
            self::CUC_CANH_SAT_QLHC_VE_TTXH => 'Cục Cảnh sát quản lý hành chính về trật tự xã hội',
        };
    }
}
