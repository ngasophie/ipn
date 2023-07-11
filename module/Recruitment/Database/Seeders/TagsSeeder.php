<?php

namespace Module\Recruitment\Database\Seeders;

use Illuminate\Database\Seeder;

class TagsSeeder extends Seeder
{
    public function run(): void
    {
        \DB::statement("
            insert into tags (id, name, description, created_by)
            values  (1, 'Đã tiếp nhận', 'Ứng viên đã được tiếp nhận', 1),
                    (2, 'Không liên hệ được', 'không liên hệ được với ứng viên', 1),
                    (3, 'Hủy ứng tuyển', 'Ứng viên hủy ứng tuyển', 1),
                    (4, 'Không đến phỏng vấn', 'Ứng viên không đến phỏng vấn', 1),
                    (5, 'Trượt phỏng vấn', 'Ứng viên bị truợt phỏng vấn', 1),
                    (6, 'Từ chối nhận việc', 'Ứng viên từ chối nhận việc', 1),
                    (7, 'Không phù hợp', 'Ứng viên không phù hợp', 1),
                    (8, 'Đã tuyển đủ', 'Ứng viên phù hợp nhưng đã tuyển đủ', 1);
        ");
    }
}
