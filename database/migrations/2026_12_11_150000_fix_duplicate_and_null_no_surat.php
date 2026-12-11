<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Isi kolom no_surat yang masih NULL dan perbaiki nomor surat duplikat
     * dalam tahun yang sama pada tabel surat_akademiks dan surat_aktifs.
     */
    public function up(): void
    {
        $this->normalizeTable('surat_akademiks');
        $this->normalizeTable('surat_aktifs');
    }

    protected function normalizeTable(string $table): void
    {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'no_surat')) {
            return;
        }

        $rows = DB::table($table)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get(['id', 'no_surat', 'created_at']);

        // Kelompokkan per tahun
        $byYear = [];
        foreach ($rows as $row) {
            $year = $row->created_at ? date('Y', strtotime($row->created_at)) : date('Y');
            $byYear[$year][] = $row;
        }

        foreach ($byYear as $year => $yearRows) {
            $used = [];
            $maxNum = 0;

            // Pass 1: pertahankan nomor yang sudah ada dan belum duplikat (atau fallback id jika null)
            // agar surat lama yang sudah dicetak tidak berubah nomornya.
            $needsReassign = [];

            foreach ($yearRows as $row) {
                $rawNum = !empty($row->no_surat) ? (int) $row->no_surat : (int) $row->id;
                if ($rawNum > 0 && !isset($used[$rawNum])) {
                    $used[$rawNum] = true;
                    if ($rawNum > $maxNum) {
                        $maxNum = $rawNum;
                    }
                    $formatted = sprintf('%03d', $rawNum);
                    if ($row->no_surat !== $formatted) {
                        DB::table($table)->where('id', $row->id)->update(['no_surat' => $formatted]);
                    }
                } else {
                    $needsReassign[] = $row;
                }
            }

            // Pass 2: berikan nomor urut berikutnya untuk data yang duplikat di tahun yang sama
            foreach ($needsReassign as $row) {
                do {
                    $maxNum++;
                } while (isset($used[$maxNum]));

                $used[$maxNum] = true;
                DB::table($table)
                    ->where('id', $row->id)
                    ->update(['no_surat' => sprintf('%03d', $maxNum)]);
            }
        }
    }

    public function down(): void
    {
        // No-op: data normalization is safe to retain
    }
};
