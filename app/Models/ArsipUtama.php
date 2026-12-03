<?php

namespace App\Models;

use App\Traits\HasDocumentTags;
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
}
