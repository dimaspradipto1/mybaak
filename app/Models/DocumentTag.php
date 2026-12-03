<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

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
}
