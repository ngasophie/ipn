<?php

namespace Module\Recruitment\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobsSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement("
            INSERT jobs(STATUS, NAME, short_desc, description)
            VALUES
                ('active', 'Shipper công nghệ', 'Lấy hàng tại Shop, giao hàng cho Khách bằng xe máy', 'Lấy hàng tại Shop, giao hàng cho Khách bằng xe máy'),
                ('active', 'Xfast 2h', 'Lấy, giao hàng hỏa tốc nội thành bằng xe máy', 'Lấy, giao hàng hỏa tốc nội thành bằng xe máy'),
                ('active', 'Tài xế ba gác', 'Lấy hàng tại Shop, giao hàng cho Khách bằng xe ba gác', 'Lấy hàng tại Shop, giao hàng cho Khách bằng xe ba gác'),
                ('active', 'Xử lý hàng hóa', 'Xử lý hàng, lên xuống hàng xe tải trong kho', 'Xử lý hàng, lên xuống hàng xe tải trong kho'),
                ('active', 'Tài xế xe tải', 'Lái xe tải trung chuyển/giao nhận hàng nội tỉnh hoặc liên tỉnh', 'Lái xe tải trung chuyển/giao nhận hàng nội tỉnh hoặc liên tỉnh'),
                ('active', 'Tài xế xe tải BBS', 'Lái xe tải trung chuyển/giao nhận hàng nội tỉnh hoặc liên tỉnh hàng trọng lượng lớn', 'Lái xe tải trung chuyển/giao nhận hàng nội tỉnh hoặc liên tỉnh hàng trọng lượng lớn'),
                ('active', 'Nhân viên Bưu cục', 'Vận hành hàng hóa và quản lý nhân viên giao nhận', 'Vận hành hàng hóa và quản lý nhân viên giao nhận'),
                ('active', 'Giám sát Xfast', 'Vận hành hàng hóa và quản lý nhân viên Xfast 2h', 'Vận hành hàng hóa và quản lý nhân viên Xfast 2h'),
                ('active', 'Giám sát kho vận', 'Vận hành hàng hóa xuất - nhập - tồn đảm bảo luồng hàng xuất về kho đúng tiến độ', 'Vận hành hàng hóa xuất - nhập - tồn đảm bảo luồng hàng xuất về kho đúng tiến độ'),
                ('active', 'Giám sát xe tải', 'Giám sát và quản lý tài xế đảm bảo mạng lưới hàng hóa', 'Giám sát và quản lý tài xế đảm bảo mạng lưới hàng hóa'),
                ('active', 'Phát triển kinh doanh', 'Tìm kiếm, tư vấn, ký kết HĐ, mở rộng thị trường khách hàng', 'Tìm kiếm, tư vấn, ký kết HĐ, mở rộng thị trường khách hàng'),
                ('active', 'Chăm sóc khách hàng', 'Tiếp nhận và xử lý khiếu nại của shop, duy trì và phát triển mối quan hệ với shop', 'Tiếp nhận và xử lý khiếu nại của shop, duy trì và phát triển mối quan hệ với shop');
            ");
    }
}
