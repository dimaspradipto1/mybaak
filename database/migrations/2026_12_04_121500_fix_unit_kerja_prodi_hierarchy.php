<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Perbaiki parent_id pada tabel unit_kerjas agar Sekretaris Prodi dan Staff
     * berada di bawah Ketua Prodi / Kepala Unit masing-masing tanpa mengubah ID.
     */
    public function up(): void
    {
        if (!Schema::hasTable('unit_kerjas')) {
            return;
        }

        $mappings = [
            // FEB
            'Sekretaris Prodi S1 Manajemen' => 'Ketua Program Studi S1 Manajemen',
            'Sekretaris Prodi S1 Akuntansi' => 'Ketua Program Studi S1 Akuntansi',
            'Sekretaris Prodi Pascasarjana Magister Manajemen' => 'Ketua Program Studi Pascasarjana Magister Manajemen',

            // FST
            'Sekretaris Program Studi Teknik Industri' => 'Ketua Program Studi Teknik Industri',
            'Sekretaris Program Studi Teknik Informatika Dan Prodi Sistem Informasi' => 'Ketua Program Studi Teknik Informatika Dan Prodi Sistem Informasi',
            'Sekretaris Program Studi Teknik Logistik Dan Perkapalan' => 'Ketua Program Studi Teknik Logistik Dan Perkapalan',
            'Staff UPPM FST' => 'Ka. UPPM FST',
            'Staff Labor Teknik Industri' => 'Ka. Laboratorium Fakultas Sains Dan Teknologi',
            'Staff Labor Teknik Komputer' => 'Ka. Laboratorium Fakultas Sains Dan Teknologi',
            'Staff Labor Proses Produksi' => 'Ka. Laboratorium Fakultas Sains Dan Teknologi',
            'Staff Humas Dan Publikasi FST' => 'Ka. Humas Dan Publikasi FST',

            // FIKES
            'Sekretaris Prodi K3' => 'Ketua Program Studi K3',
            'Sekretaris Prodi Kesling' => 'Ketua Program Studi Kesling',
        ];

        foreach ($mappings as $childName => $parentName) {
            $parent = DB::table('unit_kerjas')
                ->whereRaw('LOWER(TRIM(nama_unit)) = ?', [strtolower($parentName)])
                ->first();

            if ($parent) {
                DB::table('unit_kerjas')
                    ->whereRaw('LOWER(TRIM(nama_unit)) = ?', [strtolower($childName)])
                    ->update(['parent_id' => $parent->id]);
            }
        }
    }

    public function down(): void
    {
        // No-op: hierarchy fix is safe to retain
    }
};
