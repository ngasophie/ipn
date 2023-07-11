<?php

namespace Module\Recruitment\Supports\Enums;

enum OnboardTaskEnum: string
{
    case CREATE_MASTER_PROFILE     = 'create_profile_and_user';
    case CREATE_CONTRACT           = 'create_contract_order';
    case MIGRATION_DOCUMENTS       = 'migration_profile_documents';
    case MIGRATION_DRIVER_LICENSES = 'migration_driver_licenses';
    case MIGRATION_GUARDIANS       = 'migration_guardians';
    case MIGRATION_EKYC_PROFILE    = 'migration_ekyc_profile';

    public function label(): string
    {
        return match ($this) {
            self::CREATE_MASTER_PROFILE     => 'Tạo profile và tài khoản',
            self::CREATE_CONTRACT           => 'Tạo đề xuất hợp đồng',
            self::MIGRATION_DOCUMENTS       => 'Đồng bộ tài liệu, giấy tờ',
            self::MIGRATION_DRIVER_LICENSES => 'Đồng bộ giấy phép lái xe',
            self::MIGRATION_GUARDIANS       => 'Đồng bộ thông tin nguời bảo lãnh',
            self::MIGRATION_EKYC_PROFILE    => 'Đồng bộ hồ sơ eKYC',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::CREATE_MASTER_PROFILE     => 'Tạo master profile, user account, employee profile',
            self::CREATE_CONTRACT           => 'Tạo đề xuất hợp đồng',
            self::MIGRATION_DOCUMENTS       => 'Đồng bộ các tài liệu, giấy tờ liên quan: CMND/CCCD, Hộ khẩu, Bằng cấp, Giấy khám sức khỏe,...',
            self::MIGRATION_DRIVER_LICENSES => 'Đồng bộ thông tin giấy phép lái xe',
            self::MIGRATION_GUARDIANS       => 'Đồng bộ thông tin nguời bảo lãnh',
            self::MIGRATION_EKYC_PROFILE    => 'Đồng bộ hồ sơ eKYC ứng viên đã xác nhận',
        };
    }

    public function detail(): array
    {
        return [
            'alias'       => $this->value,
            'label'       => $this->label(),
            'description' => $this->description(),
        ];
    }
}
