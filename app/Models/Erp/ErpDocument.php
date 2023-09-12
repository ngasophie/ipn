<?php

namespace App\Models\Erp;

use App\Support\Traits\MigrateAuthorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin Builder */
class ErpDocument extends Authenticatable
{
    const UNDELETE = 0;
    const DELETED  = 1;
    const PRIVATE_DOCUMENT  = 1;
    const TYPE_CCCD = 2; // Căn cước công dân/CMND
    const TYPE_SO_HO_KHAU = 3; // Sổ hộ khẩu
    const TYPE_GUARDIAN_LETTER = 10; // Hồ sơ là Giấy bảo lãnh trách nhiệm dân sự
    const TYPE_DRIVER_LICENSE = 13; // Hồ sơ Bằng lái xe
    const TYPE_CIC = 58; // Hồ sơ tín dụng
    const THE_SINH_VIEN = 47;
    const BL_GIOI_THIEU = 48; // Bảo lãnh giới thiệu
    const TYPE_XAC_NHAN_NHAN_THAN = 55; // Giấy xác nhận nhân thân
    const TYPE_VEHICLE_RC = 60; // Giấy chứng nhận đăng ký xe
}
