<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class DocumentTag extends Model
{
    protected $fillable = [
        'taggable_type',
        'taggable_id',
        'user_id',
        'tagged_by',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function taggable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tagger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tagged_by');
    }

    /**
     * Ambil daftar pengguna (non-mahasiswa) dikelompokkan berdasarkan Unit Kerja / Role
     * untuk dropdown multi-tag di seluruh modul arsip.
     */
    public static function getGroupedTaggableUsers(?int $excludeUserId = null): Collection
    {
        $excludeId = $excludeUserId ?? Auth::id();

        return User::with(['role.unitKerja'])
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where(function ($q) {
                $q->whereDoesntHave('role', function ($r) {
                    $r->where('nama_role', 'LIKE', '%MAHASISWA%');
                })->orWhereNull('role_id');
            })
            ->orderBy('name', 'asc')
            ->get()
            ->groupBy(function ($u) {
                return $u->role?->unitKerja?->nama_unit
                    ?? $u->role?->nama_role
                    ?? 'Pengguna Lainnya';
            })
            ->sortKeys();
    }

    /**
     * Render badge tag pengguna yang rapi untuk ditampilkan di DataTable.
     */
    public static function renderBadges(Model $item): string
    {
        $tags = $item->relationLoaded('documentTags') ? $item->documentTags : collect();
        if ($tags->isEmpty()) {
            return '';
        }

        $currentUserId = Auth::id();
        $myTag = $tags->firstWhere('user_id', $currentUserId);
        $names = $tags->map(fn ($t) => $t->user?->name)->filter()->values();

        $html = '<div class="mt-1 d-flex flex-wrap align-items-center" style="gap: 4px;">';

        if ($myTag) {
            $taggerName = e($myTag->tagger?->name ?? 'Pengguna');
            $html .= '<span class="badge badge-success px-2 py-1" style="font-size: 10px; border-radius: 10px;" title="Dokumen ini ditag kepada Anda">'
                . '<i class="fa-solid fa-user-tag mr-1"></i> Ditag oleh: ' . $taggerName
                . '</span>';
        }

        if ($names->isNotEmpty()) {
            $preview = $names->take(2)->map(fn ($n) => e($n))->implode(', ');
            $extra = $names->count() > 2 ? ' +' . ($names->count() - 2) : '';
            $allTitle = e($names->implode(', '));
            $html .= '<span class="badge badge-light border text-dark px-2 py-1" style="font-size: 10px; border-radius: 10px;" title="Ditag ke: ' . $allTitle . '">'
                . '<i class="fa-solid fa-tags text-primary mr-1"></i> ' . $preview . $extra
                . '</span>';
        }

        $html .= '</div>';

        return $html;
    }
}
