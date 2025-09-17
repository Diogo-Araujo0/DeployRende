<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_criterion_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('evaluation_criterion_id');
            $table->foreign('evaluation_criterion_id', 'fk_eval_crit_tr_ecrit_id')
                ->references('id')->on('evaluation_criteria')->onDelete('cascade');
            $table->string('locale', 10)->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unique(['evaluation_criterion_id', 'locale'], 'evaluation_criterion_locale_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_criterion_translations');
    }
};
