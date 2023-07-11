<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
           create table user_driver_licenses
            (
                id           int(11) unsigned auto_increment primary key,
                user_id      int(11) unsigned                                 not null comment 'Map với users.id',
                number       varchar(20)                        null comment 'Số giấy phép lái xe',
                class        varchar(255)                       null comment 'Hạng giấy phép lái xe',
                license_date date                               null comment 'Ngày tháng cấp giấy phép',
                expiry_date  date                               null comment 'Ngày hết hạn',
                created_at   datetime default CURRENT_TIMESTAMP null,
                created_by   int(11) unsigned                                 null,
                updated_at   datetime default CURRENT_TIMESTAMP null on update CURRENT_TIMESTAMP,
                updated_by   int(11) unsigned                                 null,
                deleted_at   datetime                           null,
                deleted_by   int(11) unsigned                                 null,

                KEY `user_id_idx` (`user_id`)
            ) comment 'Lưu thông tin bằng lái xe của user';
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('user_driver_licenses');
    }
};
