<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survey_templates', function (Blueprint $table) {
            $table->dateTime('start_date')->nullable()->after('description');
            $table->dateTime('end_date')->nullable()->after('start_date');
            $table->boolean('no_deadline')->default(false)->after('end_date');
            $table->boolean('allow_image_feedback')->default(true)->after('no_deadline');
            $table->text('feedback_prompt')->nullable()->after('allow_image_feedback');
        });
    }

    public function down(): void
    {
        Schema::table('survey_templates', function (Blueprint $table) {
            $table->dropColumn([
                'start_date',
                'end_date',
                'no_deadline',
                'allow_image_feedback',
                'feedback_prompt',
            ]);
        });
    }
};
