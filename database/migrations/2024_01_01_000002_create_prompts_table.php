<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prompts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('folder_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->text('description')->nullable();
            $table->string('language')->default('en');
            $table->boolean('is_public')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->integer('version_number')->default(1);
            $table->integer('views_count')->default(0);
            $table->integer('uses_count')->default(0);
            $table->integer('favorites_count')->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->json('variables')->nullable(); // For template variables
            $table->json('metadata')->nullable(); // Additional metadata
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'folder_id']);
            $table->index('is_public');
            $table->index('is_featured');
            $table->fullText(['title', 'content', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prompts');
    }
};
