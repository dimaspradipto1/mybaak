<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('surat_templates')) {
            return;
        }

        Schema::table('surat_templates', function (Blueprint $table) {
            if (!Schema::hasColumn('surat_templates', 'penandatangan_id')) {
                $table->unsignedBigInteger('penandatangan_id')->nullable()->after('label_penandatangan');
            }
            if (!Schema::hasColumn('surat_templates', 'penandatangan_2_id')) {
                $table->unsignedBigInteger('penandatangan_2_id')->nullable()->after('penandatangan_id');
            }
        });
    }

    public function down(): void
    {
        // Non-destruktif
    }
};
