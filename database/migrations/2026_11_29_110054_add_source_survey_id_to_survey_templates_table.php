<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survey_templates', function (Blueprint $table) {
            $table->foreignId('source_survey_id')
                ->nullable()
                ->unique()
                ->constrained('surveys')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('survey_templates', function (Blueprint $table) {
            $table->dropForeign(['source_survey_id']);
            $table->dropUnique(['source_survey_id']);
            $table->dropColumn('source_survey_id');
        });
    }
};