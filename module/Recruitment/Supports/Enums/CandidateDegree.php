<?php

namespace Module\Recruitment\Supports\Enums;

enum CandidateDegree: string
{
    case TREN_DAI_HOC          = 'tren_dai_hoc';
    case DAI_HOC               = 'dai_hoc';
    case CAO_DANG              = 'cao_dang';
    case SINH_VIEN             = 'sinh_vien';
    case SO_CAP_NGHE           = 'so_cap_nghe';
    case DAY_NGHE_THUONG_XUYEN = 'day_nghe_thuong_xuyen';
    case CHUA_QUA_TAO_TAO      = 'chua_qua_dao_tao';

    public function label(): string
    {
        return match ($this) {
            self::TREN_DAI_HOC          => 'Trên đại học',
            self::DAI_HOC               => 'Đại học',
            self::CAO_DANG              => 'Cao đẳng/Cao đẳng nghề',
            self::SINH_VIEN             => 'Sinh viên',
            self::SO_CAP_NGHE           => 'Sơ cấp nghề',
            self::DAY_NGHE_THUONG_XUYEN => 'Dạy nghề thường xuyên',
            self::CHUA_QUA_TAO_TAO      => 'Chưa qua đào tạo',
        };
    }
}
