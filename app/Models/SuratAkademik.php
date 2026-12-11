<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratAkademik extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'users_id');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    /**
     * Generate nomor urut surat unik per tahun (001, 002, ...).
     * Menjamin tidak pernah ada nomor surat duplikat di tahun yang sama.
     */
    public static function generateNextNoSurat(?int $year = null): string
    {
        $targetYear = $year ?? (int) date('Y');

        $existingNumbers = static::whereYear('created_at', $targetYear)
            ->get(['id', 'no_surat'])
            ->map(fn ($row) => (int) ($row->no_surat ?: $row->id))
            ->filter(fn ($n) => $n > 0)
            ->unique()
            ->all();

        $nextNo = empty($existingNumbers) ? 1 : (max($existingNumbers) + 1);

        while (in_array($nextNo, $existingNumbers, true) || static::whereYear('created_at', $targetYear)->where('no_surat', sprintf('%03d', $nextNo))->exists()) {
            $nextNo++;
        }

        return sprintf('%03d', $nextNo);
    }
}
