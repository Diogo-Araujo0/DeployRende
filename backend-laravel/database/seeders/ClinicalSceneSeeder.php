<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ClinicalScene;
use App\Models\ClinicalSceneTranslation;

class ClinicalSceneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $scenes = [
            [
                'scene_id' => 'office',
                'enabled' => true,
                'en' => ['name' => 'Medical Office', 'description' => 'Standard medical office with basic equipment'],
            ],
            [
                'scene_id' => 'scene_002',
                'enabled' => true,
                'en' => ['name' => 'Emergency Room', 'description' => 'Hospital emergency room with advanced equipment'],
            ],
            [
                'scene_id' => 'scene_003',
                'enabled' => true,
                'en' => ['name' => 'Hospital Room', 'description' => 'Standard hospital room'],
            ],
            [
                'scene_id' => 'scene_004',
                'enabled' => true,
                'en' => ['name' => 'Operating Room', 'description' => 'Equipped operating room'],
            ],
            [
                'scene_id' => 'scene_005',
                'enabled' => true,
                'en' => ['name' => 'Outpatient Clinic', 'description' => 'Simple medical outpatient clinic'],
            ],
        ];

        foreach ($scenes as $scene) {
            $base = ClinicalScene::create([
                'scene_id' => $scene['scene_id'],
                'enabled' => $scene['enabled'],
            ]);

            ClinicalSceneTranslation::create([
                'clinical_scene_id' => $base->id,
                'locale' => 'en',
                'name' => $scene['en']['name'],
                'description' => $scene['en']['description'],
            ]);

            // Add extra locales for the first record only (standardized locales)
            if ($scene['scene_id'] === 'office') {
                ClinicalSceneTranslation::insert([
                    [
                        'clinical_scene_id' => $base->id,
                        'locale' => 'pt',
                        'name' => 'Consultório Médico',
                        'description' => 'Consultório médico padrão com equipamento básico',
                    ],
                    [
                        'clinical_scene_id' => $base->id,
                        'locale' => 'da',
                        'name' => 'Lægekonsultation',
                        'description' => 'Standard lægekontor med basalt udstyr',
                    ],
                ]);
            }
        }
    }
}
