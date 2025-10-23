<?php

use App\Enums\Ai\AiAnalysisTaskStatus;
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
        Schema::table('ai_analysis_tasks', function (Blueprint $table) {
            $table->string('status')->default(AiAnalysisTaskStatus::PROCESSING->value)->after('problem_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_analysis_tasks', function (Blueprint $table) {
            //
        });
    }
};
