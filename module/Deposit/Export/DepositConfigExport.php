<?php

namespace Module\Deposit\Export;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Module\Deposit\Services\DepositConfigService;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DepositConfigExport implements FromCollection, WithMapping, WithHeadings, ShouldAutoSize
{

    use Exportable;

    public function collection()
    {
        $depositConfigService = resolve(DepositConfigService::class);

        return $depositConfigService->convertDataConfig();
    }
    public function headings(): array
    {
        return [
            'ID config',
            'Bộ phận',
            'Vị trí',
            'Kiểu nhân viên',
            'Miền',
            'Tỉnh',
            'Kho',
            'Tổng số tiền cần đóng',
            'Số tiền cần đóng lúc nhận việc',
            'Ngày bắt đầu áp dụng',
            'Ngày kết thúc',
        ];
    }

    public function map($config): array
    {
        return [
            $config['id'],
            $config['department'],
            implode(',', $config['positions']),
            implode(',', $config['work_types']),
            $config['region'],
            implode(',', $config['provinces']),
            implode(',', $config['stations']),
            $config['payment_money'],
            $config['receivable_at_work'],
            $config['from'],
            $config['to'],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['argb' => '1b1b1b'],
                ],
            ],
        ];

        $sheet->getStyle("A1:A{$this->totalRow}")->applyFromArray($styleArray);
        $sheet->getStyle("B1:B{$this->totalRow}")->applyFromArray($styleArray);
        $sheet->getStyle("C1:C{$this->totalRow}")->applyFromArray($styleArray);
        $sheet->getStyle('A1:C1')
            ->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('9cd1b6');
    }

    public function title(): string
    {
        return 'Danh sách config cọc';
    }

}
