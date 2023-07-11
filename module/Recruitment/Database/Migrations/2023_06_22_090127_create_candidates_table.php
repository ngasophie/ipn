<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            create table candidates (
                id int ( 11 ) unsigned auto_increment primary key,
                user_id int ( 11 ) unsigned not null comment 'Map với users.id',
                name varchar ( 50 ) not null comment 'Tên ứng viên',
                job_id int ( 11 ) unsigned not null comment 'Id job đăng ký làm việc',
                district_register_id int ( 11 ) unsigned not null comment 'Id quận/huyện khi đăng ký',
                province_register_id int ( 11 ) unsigned not null comment 'Id TP/Tỉnh khi đăng ký',
                source varchar ( 255 ) null comment 'Nguồn tuyển dụng',
                channel varchar ( 255 ) null comment 'Kênh tuyển dụng',
                status enum ( 'contact', 'received', 'contact_fail', 'cancel_recruit', 'interview', 'saveinfo', 'expect_join', 'take_job', 'rejected', 'refused' ) default 'contact' not null comment 'Trạng thái',
                ekyc_id varchar ( 30 ) charset ascii null comment 'Ekyc Id của ứng viên sau khi hoàn thành bước xác thực nhân viên',
                gchat_channel_id bigint null comment 'Channel ID kênh chat ứng viên vs HR',
                master_profile_id int ( 11 ) unsigned null comment 'Master profile id của ứng viên sau khi nhận việc',
                apply_date date null comment 'Ngày ứng tuyển',
                reject_reason varchar ( 255 ) null comment 'Lý do từ chối',
                created_at datetime not null,
                created_by int ( 11 ) unsigned default 0 not null comment '= 0 khi ứng viên tự ứng tuyển',
                updated_at datetime null,
                updated_by int ( 11 ) unsigned null comment '= 0 khi ứng viên tự cập nhật thông tin',
                key user_id_idx ( user_id ),
                fulltext index search_name_idx ( name ),
                index province_idx ( province_register_id ),
                index district_idx ( district_register_id ),
                index status_idx ( status ),
                index created_at_idx ( created_at )
            ) comment 'Bảng lưu thông tin quá trình tuyển dụng của ứng viên';
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
