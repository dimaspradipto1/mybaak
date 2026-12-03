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
        if (!Schema::hasTable('document_tags')) {
            Schema::create('document_tags', function (Blueprint $table) {
                $table->id();
                $table->morphs('taggable');
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('tagged_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->unique(['taggable_type', 'taggable_id', 'user_id'], 'document_tags_unique');
                $table->index(['user_id', 'read_at'], 'document_tags_user_read_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_tags');
    }
};
