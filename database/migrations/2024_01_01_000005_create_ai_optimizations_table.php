<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_optimizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prompt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('model'); // gpt-4o, claude-3.5-sonnet, etc.
            $table->longText('original_content');
            $table->longText('optimized_content');
            $table->decimal('score', 5, 2)->nullable(); // 0-100
            $table->json('metrics')->nullable(); // clarity, specificity, context, etc.
            $table->integer('tokens_used')->default(0);
            $table->decimal('cost', 10, 6)->default(0);
            $table->integer('response_time_ms')->default(0);
            $table->text('feedback')->nullable();
            $table->boolean('applied')->default(false);
            $table->timestamp('optimized_at');
            $table->timestamps();

            $table->index(['prompt_id', 'model']);
            $table->index('optimized_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_optimizations');
    }
};
