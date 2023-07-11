<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
           CREATE TABLE `appointment_interviewers` (
              `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
              `appointment_id` INT(11) NOT NULL DEFAULT '0' COMMENT 'Id map với bảng candidate_appointments.id',
              `ghtk_user_id` INT(11) NOT NULL DEFAULT '0' COMMENT 'Map với user_id của ghtk',
              `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
              `created_by` int(11) DEFAULT NULL,
              `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              `updated_by` INT(11) DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `IDX_UNIQUE` (`appointment_id`,`ghtk_user_id`)
           ) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT 'Bảng lưu thông tin người phỏng vấn trong các cuộc hẹn';
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_interviewers');
    }
};
