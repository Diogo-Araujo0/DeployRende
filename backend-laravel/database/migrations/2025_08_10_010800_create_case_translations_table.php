<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('title_practice');
            $table->string('title_exam');
            $table->text('description')->nullable();
            $table->text('patient_prompt')->nullable();
            $table->timestamps();
            $table->unique(['case_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_translations');
    }
};
