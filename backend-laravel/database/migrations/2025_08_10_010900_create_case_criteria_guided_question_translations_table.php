<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_criteria_guided_question_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('case_criteria_guided_question_id');
            $table->foreign('case_criteria_guided_question_id', 'fk_ccgq_tr_ccgq_id')
                ->references('id')->on('case_criteria_guided_questions')->onDelete('cascade');
            $table->string('locale', 10)->index();
            $table->text('question_text');
            $table->timestamps();
            $table->unique(['case_criteria_guided_question_id', 'locale'], 'ccgq_locale_unique');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('case_criteria_guided_question_translations');
    }
};
