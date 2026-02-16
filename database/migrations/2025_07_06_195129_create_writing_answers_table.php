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
        Schema::create('writing_answers', function (Blueprint $table) {
            $table->id();
            $table->string('correct_answer');
            $table->integer('block_number');
            $table->foreignId('paragraph_id')->constrained('writing_paragraphs')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('writing_answers');
    }
};
