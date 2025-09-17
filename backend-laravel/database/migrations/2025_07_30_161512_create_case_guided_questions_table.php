<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Critérios usados em cada caso
        Schema::create('case_evaluation_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->onDelete('cascade');
            $table->foreignId('evaluation_criterion_id')->constrained('evaluation_criteria')->onDelete('cascade');
            $table->float('weight')->default(50);
            $table->unique(['case_id', 'evaluation_criterion_id'], 'case_evaluation_unique');
            $table->timestamps();
        });

        // Perguntas associadas a cada critério de cada caso
        Schema::create('case_criteria_guided_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('case_evaluation_criteria_id');
            // Explicit short foreign key name to avoid MySQL identifier length limits
            $table->foreign('case_evaluation_criteria_id', 'fk_ccg_case_eval_crit_id')
                ->references('id')->on('case_evaluation_criteria')->onDelete('cascade');
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_criteria_guided_questions');
        Schema::dropIfExists('case_evaluation_criteria');
    }
};
