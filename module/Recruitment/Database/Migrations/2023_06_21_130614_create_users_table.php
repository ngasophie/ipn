<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            CREATE TABLE users (
                id INT(11) UNSIGNED auto_increment PRIMARY KEY,
                phone VARCHAR(12) NULL,
                device_id VARCHAR(20) NULL,
                status ENUM ('active', 'disable') DEFAULT 'active' NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                created_by INT(11) UNSIGNED DEFAULT 0 NOT NULL,
                updated_at DATETIME NULL,
                updated_by INT(11) UNSIGNED NULL,
            UNIQUE KEY IDX_UNIQUE(phone, device_id)
            ) COMMENT 'Bảng thông tin xác thực ứng viên';
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
