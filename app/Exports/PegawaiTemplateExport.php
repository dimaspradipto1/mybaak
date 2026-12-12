<?php

namespace App\Exports;

use App\Models\ProgramStudi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PegawaiTemplateExport implements FromCollection, WithHeadings, WithEvents
{
    public function collection()
    {
        return collect([
            [
                'Pegawai Tendik Example, S.Kom.',
                'Tendik',
                '',
                '',
                '9900112233',
                '',
                'Staff Administrasi Akademik',
                'BAAK (Biro Administrasi Akademik dan Kemahasiswaan)',
                '',
                'tendik@uis.ac.id',
            ],
            [
                'Dosen Struktural Example, M.Kom.',
                'Dosen',
                '1012345678',
                '',
                '9900445566',
                '8877665544332211',
                'Ka. Prodi Teknik Informatika',
                'Fakultas Sains dan Teknologi (FST)',
                'S1-TEKNIK INFORMATIKA',
                'dosen@uis.ac.id',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Nama Pegawai',
            'Kategori',
            'NIDN',
            'NIP',
            'NUP',
            'NUPTK',
            'Jabatan',
            'Homebase',
            'Prodi (Khusus Dosen)',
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

                $sheet->setCellValue('L1', 'DAFTAR HOMEBASE:');
                $sheet->getStyle('L1')->getFont()->setBold(true);
                $row = 2;
                foreach ($homebases as $hb) {
                    $sheet->setCellValue('L' . $row, $hb);
                    $row++;
                }

                $prodis = ProgramStudi::pluck('program_studi')->toArray();
                $sheet->setCellValue('M1', 'DAFTAR PRODI (Khusus Kategori = Dosen):');
                $sheet->getStyle('M1')->getFont()->setBold(true);
                $row = 2;
                foreach ($prodis as $p) {
                    $sheet->setCellValue('M' . $row, $p);
                    $row++;
                }

                $sheet->getStyle('A1:J1')->getFont()->setBold(true);
                $sheet->getStyle('A1:J1')->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFD3D3D3');

                foreach (range('A', 'M') as $column) {
                    $sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }
}
