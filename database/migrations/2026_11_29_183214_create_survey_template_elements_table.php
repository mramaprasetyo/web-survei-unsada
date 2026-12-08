<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_template_elements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('template_id')
                ->constrained('survey_templates')
                ->cascadeOnDelete();

            $table->string('element_type');
            $table->longText('content')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_caption')->nullable();
            $table->unsignedInteger('order_number')->default(1);
            $table->boolean('is_required')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_template_elements');
    }
};
