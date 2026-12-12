<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pegawais')) {
            return;
        }

        Schema::table('pegawais', function (Blueprint $table) {
            if (Schema::hasColumn('pegawais', 'nidn')) {
                $table->string('nidn')->nullable()->change();
            }
            if (Schema::hasColumn('pegawais', 'nup')) {
                $table->string('nup')->nullable()->change();
            }
            if (Schema::hasColumn('pegawais', 'homebase')) {
                $table->string('homebase')->nullable()->change();
            }

            if (!Schema::hasColumn('pegawais', 'nip')) {
                $table->string('nip')->nullable()->after('nidn');
            } else {
                $table->string('nip')->nullable()->change();
            }

            if (!Schema::hasColumn('pegawais', 'nuptk')) {
                $table->string('nuptk')->nullable()->after('nup');
            }

            if (!Schema::hasColumn('pegawais', 'kategori')) {
                $table->string('kategori', 30)->default('Tendik')->after('jabatan');
            }

            if (!Schema::hasColumn('pegawais', 'program_studi_id')) {
                $table->unsignedBigInteger('program_studi_id')->nullable()->after('homebase');
            }
        });
    }

    public function down(): void
    {
        // Biarkan non-destruktif agar data existing tetap aman
    }
};
