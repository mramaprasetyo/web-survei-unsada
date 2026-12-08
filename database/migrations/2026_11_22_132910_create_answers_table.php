<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();

            // Pengisian survei
            $table->foreignId('response_id')
                ->constrained('responses')
                ->cascadeOnDelete();

            // Pertanyaan yang dijawab
            // NULL digunakan untuk Kritik & Saran
            $table->foreignId('question_id')
                ->nullable()
                ->constrained('survey_questions')
                ->nullOnDelete();

            // Jenis jawaban: rating, text, atau feedback
            $table->string('answer_type', 30);

            // Jawaban teks atau esai
            $table->longText('answer_text')->nullable();

            // Nilai rating 1 sampai 5
            $table->unsignedTinyInteger('rating_value')->nullable();

            // Lokasi file gambar lampiran
            $table->string('attachment_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
