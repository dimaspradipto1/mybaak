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
