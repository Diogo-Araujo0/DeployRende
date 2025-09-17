<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProfessionsTableSeeder::class,
            TrainingTypesTableSeeder::class,
            CaseTypesTableSeeder::class,
            SpecialtiesTableSeeder::class,
            ExamSetsTableSeeder::class,
            PatientSeeder::class,
            ClinicalSceneSeeder::class,
            ClinicalSceneTranslationSeeder::class,
            DiseaseSeeder::class,
            CasesTableSeeder::class,
            EvaluationCriteriaTableSeeder::class,
            SyncSequencesSeeder::class,
        ]);
    }
}
