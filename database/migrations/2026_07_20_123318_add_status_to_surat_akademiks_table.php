<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('surat_akademiks') && !Schema::hasColumn('surat_akademiks', 'status')) {
            Schema::table('surat_akademiks', function (Blueprint $table) {
                $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending')->after('kabauk');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('surat_akademiks') && Schema::hasColumn('surat_akademiks', 'status')) {
            Schema::table('surat_akademiks', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
