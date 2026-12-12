<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_progress', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->boolean('mastered')->default(false);
            $table->boolean('due')->default(false);

            $table->unsignedInteger('attempts')->default(0);
            $table->unsignedInteger('correct_attempts')->default(0);
            $table->unsignedInteger('wrong_attempts')->default(0);

            $table->timestamp('last_answered_at')->nullable();

            $table->unique(['user_id', 'question_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_progress');
    }
};