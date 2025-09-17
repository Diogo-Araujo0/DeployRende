<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClinicalScene;
use App\Models\ClinicalSceneTranslation;

class ClinicalSceneTranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find one existing scene to translate (e.g., office "Medical Office")
        $scene = ClinicalScene::where('scene_id', 'office')->first();
        if (!$scene) {
            $scene = ClinicalScene::first();
        }

        if (!$scene) {
            return; // no scenes available
        }

        // pt translation
        ClinicalSceneTranslation::updateOrCreate(
            ['clinical_scene_id' => $scene->id, 'locale' => 'pt'],
            [
                'name' => 'Consultório Médico',
                'description' => 'Consultório médico padrão com equipamento básico',
            ]
        );

        // Remove other locales; keep only pt and da in addition to EN

        // DA translation
        ClinicalSceneTranslation::updateOrCreate(
            ['clinical_scene_id' => $scene->id, 'locale' => 'da'],
            [
                'name' => 'Lægekonsultation',
                'description' => 'Standard lægekontor med basalt udstyr',
            ]
        );
    }
}
