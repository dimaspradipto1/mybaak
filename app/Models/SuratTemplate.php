<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SuratTemplate extends Model
{
    protected $guarded = [];

    public const KODE_SURAT_AKTIF = 'surat_aktif';
    public const KODE_SURAT_AKADEMIK = 'surat_akademik';

    public static function defaults(string $kode): array
    {
        if ($kode === self::KODE_SURAT_AKADEMIK) {
            return [
                'kode' => self::KODE_SURAT_AKADEMIK,
                'nama_template' => 'Surat Layanan Akademik',
                'judul_surat' => 'FORMULIR LAYANAN AKADEMIK',
                'kode_nomor_surat' => 'UIS.B1/LA',
                'kota_surat' => 'Batam',
                'teks_pembuka' => 'Yang bertanda tangan di bawah ini:',
                'teks_sub_pembuka' => null,
                'jabatan_penandatangan' => null,
                'label_penandatangan' => 'Hormat Saya',
                'teks_isi' => 'Sebagai bahan pertimbangan bersama ini kami lampirkan:',
                'teks_lampiran' => "Surat Pernyataan Mahasiswa Cuti/Pindah Prodi/Pindah Kelas\nKHS Terakhir\nSurat Keterangan lain yang relevan (Surat Keterangan Sakit, Surat Keterangan Bekerja dll)",
                'teks_penutup' => 'Atas perhatian saudara kami ucapkan terima kasih.',
                'teks_tembusan' => null,
                'catatan_kaki' => null,
            ];
        }

        return [
            'kode' => self::KODE_SURAT_AKTIF,
            'nama_template' => 'Surat Keterangan Aktif',
            'judul_surat' => 'SURAT KETERANGAN',
            'kode_nomor_surat' => 'UIS.B1/LL',
            'kota_surat' => 'Batam',
            'teks_pembuka' => 'Yang bertanda tangan di bawah ini:',
            'teks_sub_pembuka' => 'Dengan ini menerangkan bahwa:',
            'jabatan_penandatangan' => 'Kepala Biro Administrasi Akademik Kemahasiswaan',
            'label_penandatangan' => 'Kepala BAAK',
            'teks_isi' => 'Adalah benar mahasiswa {fakultas} Universitas Ibnu Sina yang aktif dalam perkuliahan dan kegiatan akademik pada Semester {semester} Tahun Akademik {tahun_akademik}.',
            'teks_lampiran' => null,
            'teks_penutup' => 'Demikian surat keterangan ini dibuat dengan sesungguhnya untuk dipergunakan sebagaimana mestinya.',
            'teks_tembusan' => '- Arsip',
            'catatan_kaki' => "Dokumen ini telah ditandatangani secara elektronik yang diterbitkan oleh Biro Administrasi Akademik dan Kemahasiswaan (BAAK)\nUniversitas Ibnu Sina (UIS)",
        ];
    }

    public static function forType(string $kode): self
    {
        $defaults = self::defaults($kode);

        try {
            if (Schema::hasTable('surat_templates')) {
                return static::firstOrCreate(['kode' => $kode], $defaults);
            }
        } catch (\Throwable $e) {
            // Fallback ke default jika tabel belum tersedia
        }

        return new static($defaults);
    }

    public static function replacePlaceholders(?string $text, array $vars = []): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        $result = strtr($text, $vars);
        $result = preg_replace('/[ \t]{2,}/', ' ', $result);

        return trim((string) $result);
    }

    public function getLampiranItems(): array
    {
        if (empty($this->teks_lampiran)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', (string) $this->teks_lampiran);

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }

    public function getTembusanItems(): array
    {
        if (empty($this->teks_tembusan)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', (string) $this->teks_tembusan);

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }

    /**
     * Ambil pejabat penandatangan utama (default: Ka. BAAK).
     */
    public function resolvePenandatangan(): ?Pegawai
    {
        if (!empty($this->penandatangan_id)) {
            $pegawai = Pegawai::with('user')->find($this->penandatangan_id);
            if ($pegawai) {
                return $pegawai;
            }
        }

        return Pegawai::with('user')
            ->where('jabatan', 'LIKE', '%BIRO ADMINISTRASI AKADEMIK%')
            ->orWhere('jabatan', 'LIKE', '%BAAK%')
            ->first();
    }

    /**
     * Ambil pejabat penandatangan kedua untuk Surat Akademik (default: Ka. BAUK).
     */
    public function resolvePenandatangan2(): ?Pegawai
    {
        if (!empty($this->penandatangan_2_id)) {
            $pegawai = Pegawai::with('user')->find($this->penandatangan_2_id);
            if ($pegawai) {
                return $pegawai;
            }
        }

        return Pegawai::with('user')
            ->where('jabatan', 'LIKE', '%BIRO ADMINISTRASI UMUM%')
            ->orWhere('jabatan', 'LIKE', '%BAUK%')
            ->first();
    }
}
