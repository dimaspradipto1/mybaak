<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SuratAkademik extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (SuratAkademik $surat) {
            if (empty($surat->slug) && Schema::hasColumn('surat_akademiks', 'slug')) {
                $userName = $surat->user?->name ?? User::find($surat->users_id)?->name;
                $surat->slug = static::generateUniqueSlug($userName);
            }
        });
    }

    public static function generateUniqueSlug(?string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name ?: 'mahasiswa');
        if ($base === '') {
            $base = 'mahasiswa';
        }

        $slug = $base;
        $counter = 2;
        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function getRouteKey()
    {
        if (!empty($this->slug)) {
            return $this->slug;
        }

        $name = $this->relationLoaded('user') ? $this->user?->name : null;
        if ($name) {
            return Str::slug($name) . '-' . $this->id;
        }

        return $this->getKey();
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field) {
            return $this->where($field, $value)->first();
        }

        if (Schema::hasColumn('surat_akademiks', 'slug')) {
            $found = $this->where('slug', $value)->first();
            if ($found) {
                return $found;
            }
        }

        if (is_numeric($value)) {
            return $this->where($this->getKeyName(), (int) $value)->first();
        }

        // Fallback untuk format slug-id (misal: rinaldi-letasado-6)
        if (preg_match('/-(\d+)$/', (string) $value, $matches)) {
            return $this->where($this->getKeyName(), (int) $matches[1])->first();
        }

        return null;
    }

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
