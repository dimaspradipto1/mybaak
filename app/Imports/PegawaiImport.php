<?php

namespace App\Imports;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;

class PegawaiImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure
{
    /**
     * @param  array  $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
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

        return new Pegawai([
            'users_id'   => $userId,
            'nama_staff' => $namaClean,
            'nidn'       => isset($row['nidn']) && $row['nidn'] !== '' ? (string) $row['nidn'] : null,
            'nup'        => isset($row['nup']) && $row['nup'] !== '' ? (string) $row['nup'] : null,
            'jabatan'    => trim((string) ($row['jabatan'] ?? '-')),
            'homebase'   => trim((string) ($row['homebase'] ?? 'Rektorat')),
        ]);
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
        // Failures are handled gracefully
    }
}
