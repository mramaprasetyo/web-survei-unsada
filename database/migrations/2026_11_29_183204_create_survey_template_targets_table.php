<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_template_targets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('template_id')
                ->constrained('survey_templates')
                ->cascadeOnDelete();

            $table->string('category', 30);

            $table->timestamps();

            $table->unique(['template_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_template_targets');
    }
};
