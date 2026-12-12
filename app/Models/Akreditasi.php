<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Akreditasi extends Model
{
    protected $fillable = ['users_id', 'nama_dokumen', 'file'];

    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
