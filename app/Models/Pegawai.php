<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Pegawai extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    /**
     * Urutkan sesuai hierarki struktural OTK (Rektor, Wakil Rektor, Ka. Biro, dst).
     */
    public function scopeUrutanOtk($query)
    {
        $otkOrderSql = "
            CASE
                WHEN UPPER(TRIM(jabatan)) = 'REKTOR' THEN 1
                WHEN UPPER(TRIM(jabatan)) = 'WAKIL REKTOR I' THEN 2
                WHEN UPPER(TRIM(jabatan)) = 'WAKIL REKTOR II' THEN 3
                WHEN UPPER(TRIM(jabatan)) = 'WAKIL REKTOR III' THEN 4
                WHEN UPPER(jabatan) LIKE '%BIRO ADMINISTRASI AKADEMIK%' OR UPPER(jabatan) LIKE '%BAAK%' THEN 10
                WHEN UPPER(jabatan) LIKE '%BIRO ADMINISTRASI UMUM%' OR UPPER(jabatan) LIKE '%BAUK%' THEN 11
                WHEN UPPER(jabatan) LIKE 'KA. BIRO%' OR UPPER(jabatan) LIKE 'KEPALA BIRO%' THEN 12
                WHEN UPPER(jabatan) LIKE 'KA. LPPM%' OR UPPER(jabatan) LIKE 'KEPALA LPPM%' THEN 15
                WHEN UPPER(jabatan) LIKE 'KA. LPMI%' OR UPPER(jabatan) LIKE 'KEPALA LPMI%' THEN 16
                WHEN UPPER(jabatan) LIKE 'KEPALA ICT%' OR UPPER(TRIM(jabatan)) = 'KEPALA' OR UPPER(jabatan) LIKE 'KEPALA PERPUSTAKAAN%' THEN 17
                WHEN UPPER(TRIM(jabatan)) = 'DEKAN' OR (UPPER(jabatan) LIKE 'DEKAN%' AND UPPER(jabatan) NOT LIKE '%WAKIL%') THEN 20
                WHEN UPPER(jabatan) LIKE 'WAKIL DEKAN I (%' OR UPPER(TRIM(jabatan)) = 'WAKIL DEKAN I' THEN 21
                WHEN UPPER(jabatan) LIKE 'WAKIL DEKAN II%' THEN 22
                WHEN UPPER(jabatan) LIKE 'WAKIL DEKAN III%' THEN 23
                WHEN UPPER(jabatan) LIKE '%KETUA PROGRAM STUDI%' OR UPPER(jabatan) LIKE '%KA. PRODI%' OR UPPER(jabatan) LIKE '%KAPRODI%' THEN 30
                WHEN UPPER(jabatan) LIKE '%SEKRETARIS PRODI%' OR UPPER(jabatan) LIKE '%SEKRETARIS PROGRAM STUDI%' THEN 35
                WHEN UPPER(jabatan) LIKE '%KABID%' THEN 40
                WHEN UPPER(jabatan) LIKE '%KA. UPPM%' OR UPPER(jabatan) LIKE '%KA. LAB%' OR UPPER(jabatan) LIKE '%KA. HUMAS%' THEN 43
                WHEN UPPER(TRIM(jabatan)) IN ('UPMI', 'UPPM', 'GKM') THEN 45
                WHEN UPPER(jabatan) LIKE '%DIVISI%' OR UPPER(jabatan) LIKE '%PROGRAMMER%' OR UPPER(jabatan) LIKE '%OPERATOR%' OR UPPER(jabatan) LIKE '%ADMIN%' OR UPPER(jabatan) LIKE '%KASIR%' THEN 50
                WHEN UPPER(jabatan) LIKE '%TATA USAHA%' THEN 55
                WHEN UPPER(jabatan) LIKE '%PUSTAKAWAN%' OR UPPER(jabatan) LIKE '%LABORAN%' OR UPPER(jabatan) LIKE '%HUMAS%' THEN 60
                WHEN UPPER(jabatan) LIKE '%STAFF%' THEN 70
                ELSE 99
            END ASC, nama_staff ASC
        ";

        return $query->orderByRaw($otkOrderSql);
    }

    /**
     * Jika pegawai berkategori Dosen, sinkronkan otomatis ke tabel dosens
     * agar tidak perlu input dua kali.
     */
    public function syncToDosen(): void
    {
        if (strtolower((string) $this->kategori) !== 'dosen') {
            return;
        }

        if (!Schema::hasTable('dosens')) {
            return;
        }

        $email = $this->user?->email;
        $dosen = null;

        if (!empty($this->nidn)) {
            $dosen = Dosen::where('nidn', $this->nidn)->first();
        }
        if (!$dosen && !empty($this->nuptk)) {
            $dosen = Dosen::where('nuptk', $this->nuptk)->first();
        }
        if (!$dosen && !empty($email)) {
            $dosen = Dosen::where('email', $email)->first();
        }
        if (!$dosen) {
            $dosen = Dosen::where('nama_dosen', $this->nama_staff)->first();
        }

        $payload = [
            'nama_dosen' => $this->nama_staff,
            'nidn' => $this->nidn,
            'nup' => $this->nup,
            'nuptk' => $this->nuptk,
            'email' => $email,
        ];

        if (!empty($this->program_studi_id)) {
            $payload['program_studi_id'] = $this->program_studi_id;
        }

        if ($dosen) {
            $dosen->update($payload);
        } else {
            Dosen::create($payload);
        }
    }
}
