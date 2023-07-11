<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            create table erp_hrm_uni.candidate_logs
            (
                id           bigint unsigned auto_increment primary key,
                user_id      int unsigned             not null,
                candidate_id int unsigned             not null,
                action       varchar(40)              not null,
                `desc`       varchar(255)             not null,
                old_value    varchar(255)             null,
                new_value    varchar(255)             not null,
                `column`     varchar(40)              null comment 'changed/ref column',
                created_by   int unsigned default '0' not null comment 'If value is 0, it''s the object itself; if non-zero, it''s a ghtk user/staff.',
                created_at   datetime                 not null default CURRENT_TIMESTAMP,

                key user_id_idx (user_id),
                key candidate_id_idx (candidate_id),
                index action_idx (action)
            ) collate = utf8mb4_unicode_ci;
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_logs');
    }
};
