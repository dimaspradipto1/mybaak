<?php

namespace App\Models;

use App\Traits\HasDocumentTags;
use Illuminate\Database\Eloquent\Model;

class Akreditasi extends Model
{
    use HasDocumentTags;

    protected $fillable = ['users_id', 'nama_dokumen', 'file'];

    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
