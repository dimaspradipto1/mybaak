<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('surat_templates')) {
            Schema::create('surat_templates', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 50)->unique();
                $table->string('nama_template', 120);
                $table->string('judul_surat', 150);
                $table->string('kode_nomor_surat', 80)->nullable();
                $table->string('kota_surat', 80)->default('Batam');
                $table->text('teks_pembuka')->nullable();
                $table->text('teks_sub_pembuka')->nullable();
                $table->string('jabatan_penandatangan', 200)->nullable();
                $table->string('label_penandatangan', 120)->nullable();
                $table->text('teks_isi')->nullable();
                $table->text('teks_lampiran')->nullable();
                $table->text('teks_penutup')->nullable();
                $table->text('teks_tembusan')->nullable();
                $table->text('catatan_kaki')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_templates');
    }
};
