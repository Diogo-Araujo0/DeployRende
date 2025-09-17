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
        Schema::create('diseases', function (Blueprint $table) {
            $table->id();
            $table->boolean('enabled')->default(true);

            $table->foreignId('specialty_id')->constrained('specialties');
            
            // Heart Auscultation Data
            $table->json('heart_auscultation')->nullable();
            
            // Lung Auscultation Data  
            $table->json('lung_auscultation')->nullable();
            
            // Eye Exam Data
            $table->json('eye_exam')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diseases');
    }
};
