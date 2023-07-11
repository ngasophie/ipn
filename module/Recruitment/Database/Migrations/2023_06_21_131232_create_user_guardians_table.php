<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            CREATE TABLE user_guardians (
                id INT UNSIGNED auto_increment PRIMARY KEY,
                user_id INT UNSIGNED NOT NULL COMMENT 'Map với users.id',
                relation VARCHAR (50) NULL COMMENT 'Mối quan hệ với chủ hộ',
                fullname VARCHAR (50) NOT NULL COMMENT 'Họ tên thành viên',
                birthday DATE NULL COMMENT 'Ngày sinh',
                gender ENUM ('male', 'female', 'other') NULL COMMENT 'Giới tính',
                nationality VARCHAR (50) DEFAULT 'Vietnam' NULL COMMENT 'Quốc tịch',
                ethnic VARCHAR (20) DEFAULT 'kinh' NULL COMMENT 'Dân tộc',
                personal_id VARCHAR (30) NULL COMMENT 'Số CMND/CCCD',
                authentic_place VARCHAR (255) NULL COMMENT 'Nơi xác thực',
                phone VARCHAR (20) NULL COMMENT 'Số điện thoại liên hệ',
                resident_address_province INT NULL COMMENT 'Địa chỉ thường trú Tỉnh/TP',
                resident_address_district INT NULL COMMENT 'Địa chỉ thường trú Quận/ huyện',
                resident_address_sub_district INT NULL COMMENT 'Địa chỉ thường trú Xã/phường',
                resident_address_detail VARCHAR (255) NULL COMMENT 'Địa chỉ thường trú chi tiết',
                current_address_province INT NULL COMMENT 'Chỗ ở hiện tại Tỉnh/Tp',
                current_address_district INT NULL COMMENT 'Chỗ ở hiện tại Quận/huyện',
                current_address_sub_district INT NULL COMMENT 'Chỗ ở hiện tại Phường/xã',
                current_address_detail VARCHAR (255) NULL COMMENT 'Chỗ ở hiện tại chi tiết',
                created_by INT(11) UNSIGNED,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_by INT(11) UNSIGNED NULL,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
                deleted_by INT(11) UNSIGNED NULL,
                deleted_at DATETIME NULL,

                KEY `user_id_idx` (`user_id`)
            ) COMMENT 'Bảng lưu thông tin người bảo lãnh';
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('user_guardians');
    }
};
