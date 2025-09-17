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
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profession_id')->constrained('professions');
            $table->foreignId('training_type_id')->constrained('training_types');
            $table->foreignId('case_type_id')->constrained('case_types');
            $table->foreignId('specialty_id')->constrained('specialties');
            // Define disease_id now; FK will be enforced in a later migration (diseases is created after this one)
            $table->foreignId('disease_id')->nullable()->index();
            $table->integer('duration_minutes');
            $table->integer('preparation_minutes');
            $table->boolean('supports_guided')->default(false);
            $table->boolean('enabled')->default(true);
            $table->string('icon')->nullable();
            $table->string('patient_avatar_id')->nullable();
            $table->string('clinical_scene_id')->nullable();
            $table->json('settings')->nullable();
            $table->unsignedTinyInteger('content_weight');
            $table->unsignedTinyInteger('communication_weight');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
