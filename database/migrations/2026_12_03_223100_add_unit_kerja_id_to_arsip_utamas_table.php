<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('arsip_utamas') && !Schema::hasColumn('arsip_utamas', 'unit_kerja_id')) {
            Schema::table('arsip_utamas', function (Blueprint $table) {
                $table->unsignedBigInteger('unit_kerja_id')->nullable()->after('user_id');
                $table->foreign('unit_kerja_id')->references('id')->on('unit_kerjas')->nullOnDelete();
            });

            // Backfill unit_kerja_id dari role user pemilik arsip sebelumnya
            try {
                DB::statement("
                    UPDATE arsip_utamas a
                    JOIN users u ON a.user_id = u.id
                    JOIN roles r ON u.role_id = r.id
                    SET a.unit_kerja_id = r.unit_kerja_id
                    WHERE a.unit_kerja_id IS NULL AND r.unit_kerja_id IS NOT NULL
                ");
            } catch (\Throwable $e) {
                // Skip if tables/relations are empty
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('arsip_utamas') && Schema::hasColumn('arsip_utamas', 'unit_kerja_id')) {
            Schema::table('arsip_utamas', function (Blueprint $table) {
                $table->dropForeign(['unit_kerja_id']);
                $table->dropColumn('unit_kerja_id');
            });
        }
    }
};
