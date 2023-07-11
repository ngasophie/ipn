<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            create table user_documents
            (
                id           int(11) unsigned auto_increment primary key,
                user_id      int(11) unsigned                                  not null comment 'Map với candidates.id',
                document_id  int(11) unsigned                                  not null comment 'Map với bảng emp_documents',
                file_path    varchar(255)                         null comment 'Path của file',
                request_id   varchar(23)                          null comment 'Cùng lần upload thì sẽ chung request id',
                num_of_pages tinyint                              null comment 'Số trang của tài liệu',
                status       enum ('new', 'approved', 'rejected') null comment 'Trạng thái tài liệu',
                created_at   datetime                             null,
                created_by   int(11) unsigned                     null,
                updated_at   datetime                             null,
                updated_by   int(11) unsigned                     null,
                deleted_at   datetime                             null,
                deleted_by   int                                  null,

                KEY `user_id_idx` (`user_id`),
                INDEX `document_id_idx` (`document_id`)
            ) comment 'Bảng lưu thông tin file hồ sơ của user';
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('user_documents');
    }
};
