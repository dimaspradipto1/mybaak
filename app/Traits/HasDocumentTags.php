<?php

namespace App\Traits;

use App\Models\DocumentTag;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasDocumentTags
{
    /**
     * Relasi ke catatan tag dokumen (polymorphic).
     */
    public function documentTags(): MorphMany
    {
        return $this->morphMany(DocumentTag::class, 'taggable');
    }

    /**
     * Relasi ke daftar pengguna yang di-tag pada dokumen ini.
     */
    public function taggedUsers(): MorphToMany
    {
        return $this->morphToMany(User::class, 'taggable', 'document_tags', 'taggable_id', 'user_id')
            ->withPivot(['tagged_by', 'read_at'])
            ->withTimestamps();
    }

    /**
     * Sinkronisasi multi-tag pengguna untuk dokumen ini.
     * Menjaga nilai read_at untuk pengguna yang sudah di-tag sebelumnya.
     */
    public function syncTaggedUsers(array $userIds, ?int $taggedBy = null): void
    {
        $cleanIds = collect($userIds)
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->reject(fn ($id) => $id === (int) ($this->user_id ?? $this->users_id ?? 0))
            ->values();

        // Hapus tag yang tidak lagi dipilih
        $this->documentTags()
            ->whereNotIn('user_id', $cleanIds->all())
            ->delete();

        if ($cleanIds->isEmpty()) {
            return;
        }

        $existingUserIds = $this->documentTags()
            ->whereIn('user_id', $cleanIds->all())
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        // Tag baru hanya untuk pengguna yang tercatat di OTK
        $newUserIds = DocumentTag::taggableUsers()
            ->whereKey($cleanIds->diff($existingUserIds)->all())
            ->pluck('id');

        foreach ($newUserIds as $uid) {
            $this->documentTags()->create([
                'user_id'   => $uid,
                'tagged_by' => $taggedBy,
                'read_at'   => null,
            ]);
        }
    }

    /**
     * Cek apakah pengguna tertentu di-tag pada dokumen ini.
     */
    public function isTaggedFor(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        if ($this->relationLoaded('documentTags')) {
            return $this->documentTags->contains('user_id', $userId);
        }

        if ($this->relationLoaded('taggedUsers')) {
            return $this->taggedUsers->contains('id', $userId);
        }

        return $this->documentTags()->where('user_id', $userId)->exists();
    }

    /**
     * Boot trait: otomatis bersihkan tag saat dokumen dihapus.
     */
    public static function bootHasDocumentTags(): void
    {
        static::deleting(function ($model) {
            $model->documentTags()->delete();
        });
    }
}
