<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $permissions = [
        'akreditasi_view'   => 'Lihat Akreditasi',
        'akreditasi_create' => 'Tambah Akreditasi',
        'akreditasi_edit'   => 'Edit Akreditasi',
        'akreditasi_delete' => 'Hapus Akreditasi',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('akreditasis')) {
            Schema::create('akreditasis', function (Blueprint $table) {
                $table->id();
                $table->foreignId('users_id')->constrained('users')->cascadeOnDelete();
                $table->string('nama_dokumen');
                $table->string('file');
                $table->timestamps();
            });
        }

        // Ditambahkan di sini karena PermissionSeeder mengosongkan hak akses seluruh role.
        foreach ($this->permissions as $slug => $name) {
            DB::table('permissions')->insertOrIgnore([
                'name'       => $name,
                'slug'       => $slug,
                'module'     => 'Arsip',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('permissions')->whereIn('slug', array_keys($this->permissions))->delete();
        Schema::dropIfExists('akreditasis');
    }
};
