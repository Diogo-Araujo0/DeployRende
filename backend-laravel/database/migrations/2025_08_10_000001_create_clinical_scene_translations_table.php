<?php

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
        Schema::create('clinical_scene_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinical_scene_id')->constrained('clinical_scenes')->cascadeOnDelete();
            $table->string('locale', 10)->index(); // e.g., en, pt, pt
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['clinical_scene_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinical_scene_translations');
    }
};
