<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prompt_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prompt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('version_number');
            $table->longText('content');
            $table->text('change_summary')->nullable();
            $table->json('diff')->nullable(); // Store diff data
            $table->string('commit_hash', 40)->unique(); // Git-style hash
            $table->timestamp('committed_at');
            $table->timestamps();

            $table->index(['prompt_id', 'version_number']);
            $table->unique(['prompt_id', 'version_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prompt_versions');
    }
};
