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
        Schema::create('crossword_words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crossword_grid_id')->constrained()->onDelete('cascade');
            $table->string('word');
            $table->string('clue');
            $table->integer('row');
            $table->integer('col');
            $table->enum('direction', ['across', 'down']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crossword_words');
    }
};
