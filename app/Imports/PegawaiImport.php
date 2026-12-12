<?php

namespace App\Imports;

use App\Models\Pegawai;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;

class PegawaiImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure
{
    public function model(array $row)
    {
        $nama = $row['nama_pegawai'] ?? $row['nama_staff'] ?? $row['nama'] ?? null;

        if (!$nama || trim((string) $nama) === '') {
            return null;
        }

        $namaClean = trim((string) $nama);
        $email = trim((string) ($row['email_akun_opsional'] ?? $row['email_akun'] ?? $row['email'] ?? ''));

        $matchedUser = null;
        if ($email !== '') {
            $matchedUser = User::where('email', $email)->first();
        }
        if (!$matchedUser) {
            $matchedUser = User::where('name', 'LIKE', $namaClean)->first();
        }

        $userId = $matchedUser?->id ?? Auth::id() ?? User::value('id') ?? 1;

        $kategoriRaw = strtolower(trim((string) ($row['kategori'] ?? 'tendik')));
        $kategori = $kategoriRaw === 'dosen' ? 'Dosen' : 'Tendik';

        $prodiName = trim((string) ($row['prodi_khusus_dosen'] ?? $row['prodi'] ?? $row['program_studi'] ?? ''));
        $prodi = $prodiName !== '' ? ProgramStudi::where('program_studi', 'like', '%' . $prodiName . '%')->first() : null;

        $data = [
            'users_id'   => $userId,
            'nama_staff' => $namaClean,
            'nidn'       => isset($row['nidn']) && trim((string) $row['nidn']) !== '' ? trim((string) $row['nidn']) : null,
            'nup'        => isset($row['nup']) && trim((string) $row['nup']) !== '' ? trim((string) $row['nup']) : null,
            'jabatan'    => trim((string) ($row['jabatan'] ?? '-')),
            'homebase'   => isset($row['homebase']) && trim((string) $row['homebase']) !== '' ? trim((string) $row['homebase']) : null,
        ];

        if (Schema::hasColumn('pegawais', 'nip')) {
            $data['nip'] = isset($row['nip']) && trim((string) $row['nip']) !== '' ? trim((string) $row['nip']) : null;
        }
        if (Schema::hasColumn('pegawais', 'nuptk')) {
            $data['nuptk'] = isset($row['nuptk']) && trim((string) $row['nuptk']) !== '' ? trim((string) $row['nuptk']) : null;
        }
        if (Schema::hasColumn('pegawais', 'kategori')) {
            $data['kategori'] = $kategori;
        }
        if (Schema::hasColumn('pegawais', 'program_studi_id')) {
            $data['program_studi_id'] = $prodi?->id;
        }

        $pegawai = Pegawai::create($data);
        $pegawai->syncToDosen();

        return null;
    }

    public function rules(): array
    {
        return [
            '*.nama_pegawai' => 'nullable|string',
            '*.nama_staff'   => 'nullable|string',
            '*.nama'         => 'nullable|string',
            '*.jabatan'      => 'nullable|string',
            '*.homebase'     => 'nullable|string',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        // Failures handled gracefully
    }
}
