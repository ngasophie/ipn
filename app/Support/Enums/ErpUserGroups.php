<?php

namespace App\Support\Enums;

enum ErpUserGroups: int
{
    case SUPER_ADMIN     = 1;
    case STATION_MANAGER = 2;
    case HR              = 3;
    case CUSTOMER_CARE   = 4;
    case MODULE_MANAGER  = 5;
    case DISTRIBUTOR     = 6;
    case CASHIER         = 7;
    case ACCOUNTANT      = 8;
    case SALE            = 9;
    case SALE_B2C        = 10;
    case TELESALES       = 11;
    case CARRIER         = 12;
    case GUEST           = 13;
    case COD_DISTRIBUTOR = 14;
    case ENGINEER        = 15;
    case DRIVER          = 16;
    case PK_NOW          = 17;
    case D_NOW           = 18;
    case POST_OFFICE     = 19;
    case DEVICE          = 20;
    case ONLY_CHECKIN    = 21;
    case BMR             = 22;
    case WH_STAFF        = 23;
    case DIST_CASH       = 24;
    case ADMIN_OFFICE    = 25; // Hành chính
    case WH_STAFF_ONSITE = 26; // NV Xử lý hàng onsite

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN     => 'Administrator',
            self::STATION_MANAGER => 'Giám đốc chi nhánh',
            self::HR              => 'Hành chính nhân sự',
            self::CUSTOMER_CARE   => 'Chăm sóc khách hàng',
            self::MODULE_MANAGER  => 'Quản lý module',
            self::DISTRIBUTOR     => 'Điều phối',
            self::CASHIER         => 'Thu ngân',
            self::ACCOUNTANT      => 'Kế toán',
            self::SALE            => 'Sale',
            self::SALE_B2C        => 'Sale B2C',
            self::TELESALES       => 'Telesale',
            self::CARRIER         => 'COD',
            self::GUEST           => 'Khách',
            self::COD_DISTRIBUTOR => 'COD kho vận',
            self::ENGINEER        => 'Kỹ thuật',
            self::DRIVER          => 'Tài xế xe tải',
            self::PK_NOW          => 'PK Now',
            self::D_NOW           => 'T NOW',
            self::POST_OFFICE     => 'Bưu cục',
            self::DEVICE          => 'Device',
            self::ONLY_CHECKIN    => 'OnlyCheckin',
            self::BMR             => 'Ban Mở Rộng',
            self::WH_STAFF        => 'Phụ kho',
            self::DIST_CASH       => 'Điều phối chốt hàng & tiền',
            self::ADMIN_OFFICE    => 'Bộ phận hành chính',
            self::WH_STAFF_ONSITE => 'Xử lý hàng onsite',
        };
    }
}
