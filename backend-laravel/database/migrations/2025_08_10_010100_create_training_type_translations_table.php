<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_type_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_type_id')->constrained('training_types')->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('name');
            $table->timestamps();
            $table->unique(['training_type_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_type_translations');
    }
};
