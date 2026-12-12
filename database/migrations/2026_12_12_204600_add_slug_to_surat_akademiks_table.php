<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('surat_akademiks') && !Schema::hasColumn('surat_akademiks', 'slug')) {
            Schema::table('surat_akademiks', function (Blueprint $table) {
                $table->string('slug')->nullable()->unique()->after('no_surat');
            });

            // Backfill slug dari nama mahasiswa untuk data yang sudah ada
            $rows = DB::table('surat_akademiks')
                ->leftJoin('users', 'surat_akademiks.users_id', '=', 'users.id')
                ->select('surat_akademiks.id', 'users.name')
                ->orderBy('surat_akademiks.id', 'asc')
                ->get();

            $used = [];
            foreach ($rows as $row) {
                $base = Str::slug($row->name ?: ('surat-akademik-' . $row->id));
                if ($base === '') {
                    $base = 'surat-akademik-' . $row->id;
                }
                $slug = $base;
                $counter = 2;
                while (isset($used[$slug])) {
                    $slug = $base . '-' . $counter;
                    $counter++;
                }
                $used[$slug] = true;

                DB::table('surat_akademiks')
                    ->where('id', $row->id)
                    ->update(['slug' => $slug]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('surat_akademiks') && Schema::hasColumn('surat_akademiks', 'slug')) {
            Schema::table('surat_akademiks', function (Blueprint $table) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            });
        }
    }
};
