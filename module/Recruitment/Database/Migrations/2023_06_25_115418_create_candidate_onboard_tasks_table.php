<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            create table candidate_onboard_tasks
            (
                id              int(11) unsigned primary key auto_increment,
                candidate_id    int(11) unsigned,
                alias           varchar(30),
                status          enum ('pending', 'completed', 'failed') default 'pending',
                additional_info json null                               default null comment 'Các task cần thực hiện trước, thông tin lỗi nếu có, kết quả',
                created_by      int(11) unsigned,
                created_at      timestamp                               default current_timestamp,
                updated_at      timestamp                               default current_timestamp on update current_timestamp,

                key candidate_id (candidate_id)
            ) collate = utf8mb4_unicode_ci;
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_onboard_tasks');
    }
};
