<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamSetsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Base records without translatable fields
        DB::table('exam_sets')->insert([
            [
                'id' => 1,
                'profession_id' => 1, // Medical
                'case_count' => 8,
                'duration_minutes' => 80,
                'case_types' => json_encode(['history_taking', 'clinical_examination', 'diagnosis']),
                'system_generated' => null,
            ],
            [
                'id' => 2,
                'profession_id' => 1, // Medical
                'case_count' => 6,
                'duration_minutes' => 60,
                'case_types' => json_encode(['history_taking', 'clinical_examination']),
                'system_generated' => null,
            ],
            [
                'id' => 3,
                'profession_id' => 1, // Medical
                'case_count' => null,
                'duration_minutes' => null,
                'case_types' => json_encode(['history_taking', 'clinical_examination', 'diagnosis', 'counselling']),
                'system_generated' => json_encode([
                    'available' => true,
                    'maxCases' => 20,
                    'caseTypes' => ['history_taking', 'clinical_examination', 'diagnosis', 'counselling'],
                ]),
            ],
        ]);

        // EN translations
        DB::table('exam_set_translations')->insert([
            ['exam_set_id' => 1, 'locale' => 'en', 'name' => 'General Clinical Skills Assessment'],
            ['exam_set_id' => 2, 'locale' => 'en', 'name' => 'Neurology Focused Assessment'],
            ['exam_set_id' => 3, 'locale' => 'en', 'name' => 'System Generated'],
        ]);

        // Additional translations for the first record (id=1) - standardized locales
        DB::table('exam_set_translations')->insert([
            ['exam_set_id' => 1, 'locale' => 'pt', 'name' => 'Avaliação Geral de Competências Clínicas'],
            ['exam_set_id' => 1, 'locale' => 'da', 'name' => 'Generel Kliniske Færdigheder Vurdering'],
        ]);
    }
}
