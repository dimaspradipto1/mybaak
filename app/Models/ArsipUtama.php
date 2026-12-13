<?php

namespace App\Models;

use App\Traits\HasDocumentTags;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ArsipUtama extends Model
{
    use HasDocumentTags;

    protected $guarded = [];

    public function kategoriArsip()
    {
        return $this->belongsTo(KategoriArsip::class, 'kategori_arsip_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    /**
     * Batasi arsip yang boleh dilihat pengguna.
     *
     * SUPER ADMIN dan ADMIN melihat seluruh data. Pengguna lain melihat:
     * 1. Data miliknya sendiri
     * 2. Data dari seluruh unit/staff di bawah hierarki unit kerjanya (jika memiliki bawahan)
     * 3. Data di mana dirinya di-tag
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->is_superadmin || $user->is_admin) {
            return $query;
        }

        $unitKerja = $user->role?->unitKerja;
        $subordinateUnitIds = $unitKerja
            ? array_values(array_diff($unitKerja->getAllDescendantIds(), [$unitKerja->id]))
            : [];

        return $query->where(function ($outer) use ($user, $subordinateUnitIds) {
            $outer->where('user_id', $user->id)
                ->orWhereHas('documentTags', fn ($tagQ) => $tagQ->where('user_id', $user->id));

            if (!empty($subordinateUnitIds)) {
                $outer->orWhereIn('unit_kerja_id', $subordinateUnitIds)
                    ->orWhereHas('user.role', fn ($q) => $q->whereIn('unit_kerja_id', $subordinateUnitIds));
            }
        });
    }
}
