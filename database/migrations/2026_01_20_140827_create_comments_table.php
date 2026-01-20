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
      Schema::create('comments', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->string('source'); // Contoh: Kompas.com, Detik.com
        $table->text('cleaned_comment'); // Hasil pembersihan teks
        $table->string('topic_label'); // Hasil pemetaan LDA (Job Impact, dll)
        $table->string('sentiment_label'); // Hasil IndoBERT (Positive, dll)
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
