<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PegawaiTemplateExport implements FromCollection, WithHeadings, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect([
            [
                'Pegawai Example, S.Kom., M.Kom.',
                '1012345678',
                '9900112233',
                'Staff Administrasi Akademik',
                'BAAK (Biro Administrasi Akademik dan Kemahasiswaan)',
                'pegawai@uis.ac.id',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Nama Pegawai',
            'NIDN',
            'NUP',
            'Jabatan',
            'Homebase',
            'Email Akun (Opsional)',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;

                $homebases = [
                    'Rektorat',
                    'Fakultas Ekonomi dan Bisnis (FEB)',
                    'Fakultas Sains dan Teknologi (FST)',
                    'Fakultas Ilmu Kesehatan (FIKES)',
                    'BAAK (Biro Administrasi Akademik dan Kemahasiswaan)',
                ];

                $sheet->setCellValue('H1', 'DAFTAR HOMEBASE (Copy text di bawah):');
                $sheet->getStyle('H1')->getFont()->setBold(true);

                $row = 2;
                foreach ($homebases as $hb) {
                    $sheet->setCellValue('H' . $row, $hb);
                    $row++;
                }

                $sheet->getDelegate()->getColumnDimension('H')->setAutoSize(true);
                $sheet->getStyle('A1:F1')->getFont()->setBold(true);
                $sheet->getStyle('A1:F1')->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFD3D3D3');

                foreach (range('A', 'F') as $column) {
                    $sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }
}
