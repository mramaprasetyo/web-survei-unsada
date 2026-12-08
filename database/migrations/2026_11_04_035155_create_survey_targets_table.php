<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_targets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('survey_id')
                ->constrained('surveys')
                ->cascadeOnDelete();

            $table->string('category', 30);

            $table->timestamps();

            $table->unique(['survey_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_targets');
    }
};
