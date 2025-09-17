<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Disease;
use Illuminate\Support\Facades\DB;

class DiseaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Map disease EN names to specialty EN names that exist in specialties seeder
        $diseaseToSpecialty = [
            'Hypertension' => 'Cardiology',
            'Atopic Dermatitis' => 'Dermatology',
            'Pneumonia' => 'Pulmonology',
            'Heart Failure' => 'Cardiology',
            'Peptic Ulcer Disease' => 'Gastroenterology',
            'Chronic Obstructive Pulmonary Disease (COPD)' => 'Pulmonology',
            'Stroke' => 'Neurology',
        ];
        $diseases = [
            [
                'en' => [
                    'name' => 'Hypertension',
                    'description' => "High blood pressure, a common condition that affects the body's arteries. Often asymptomatic but can lead to severe complications if untreated.",
                ],
                'enabled' => true,
                'heart_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Heart_Anterior_Aortic' => 'normal',
                        'Heart_Anterior_Pulmonic' => 'normal',
                        'Heart_Anterior_Erbs' => 'normal',
                        'Heart_Anterior_Tricuspid' => 'normal',
                        'Heart_Anterior_Mitral' => 'normal',
                        'Heart_Posterior_Aortic' => 'normal',
                        'Heart_Posterior_Pulmonic' => 'normal',
                        'Heart_Posterior_Erbs' => 'normal',
                        'Heart_Posterior_Tricuspid' => 'normal',
                        'Heart_Posterior_Mitral' => 'normal',
                    ]
                ],
                'lung_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Lung_Anterior_Bronchial_Right' => 'normal',
                        'Lung_Anterior_Bronchial_Left' => 'normal',
                        'Lung_Anterior_Bronchovesicular_Right' => 'normal',
                        'Lung_Anterior_Bronchovesicular_Left' => 'normal',
                        'Lung_Anterior_Vesicular_Right' => 'normal',
                        'Lung_Anterior_Vesicular_Left' => 'normal',
                        'Lung_Posterior_Bronchial_Right' => 'normal',
                        'Lung_Posterior_Bronchial_Left' => 'normal',
                        'Lung_Posterior_Bronchovesicular_Right' => 'normal',
                        'Lung_Posterior_Bronchovesicular_Left' => 'normal',
                        'Lung_Posterior_Vesicular_Right' => 'normal',
                        'Lung_Posterior_Vesicular_Left' => 'normal',
                    ]
                ],
                'eye_exam' => [
                    'rightEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ],
                    'leftEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ]
                ],
                // specialty resolved later
            ],
            [
                'en' => [
                    'name' => 'Atopic Dermatitis',
                    'description' => 'A chronic inflammatory skin condition (eczema) characterized by pruritus and eczematous lesions, often associated with atopy.',
                ],
                'enabled' => true,
                'heart_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Heart_Anterior_Aortic' => 'normal',
                        'Heart_Anterior_Pulmonic' => 'normal',
                        'Heart_Anterior_Erbs' => 'normal',
                        'Heart_Anterior_Tricuspid' => 'normal',
                        'Heart_Anterior_Mitral' => 'normal',
                        'Heart_Posterior_Aortic' => 'normal',
                        'Heart_Posterior_Pulmonic' => 'normal',
                        'Heart_Posterior_Erbs' => 'normal',
                        'Heart_Posterior_Tricuspid' => 'normal',
                        'Heart_Posterior_Mitral' => 'normal',
                    ]
                ],
                'lung_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Lung_Anterior_Bronchial_Right' => 'normal',
                        'Lung_Anterior_Bronchial_Left' => 'normal',
                        'Lung_Anterior_Bronchovesicular_Right' => 'normal',
                        'Lung_Anterior_Bronchovesicular_Left' => 'normal',
                        'Lung_Anterior_Vesicular_Right' => 'normal',
                        'Lung_Anterior_Vesicular_Left' => 'normal',
                        'Lung_Posterior_Bronchial_Right' => 'normal',
                        'Lung_Posterior_Bronchial_Left' => 'normal',
                        'Lung_Posterior_Bronchovesicular_Right' => 'normal',
                        'Lung_Posterior_Bronchovesicular_Left' => 'normal',
                        'Lung_Posterior_Vesicular_Right' => 'normal',
                        'Lung_Posterior_Vesicular_Left' => 'normal',
                    ]
                ],
                'eye_exam' => [
                    'rightEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ],
                    'leftEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ]
                ],
                // specialty resolved later
            ],
            [
                'en' => [
                    'name' => 'Pneumonia',
                    'description' => 'Infection that inflames the air sacs in one or both lungs. Can be caused by bacteria, viruses, or fungi.',
                ],
                'enabled' => true,
                'heart_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Heart_Anterior_Aortic' => 'normal',
                        'Heart_Anterior_Pulmonic' => 'normal',
                        'Heart_Anterior_Erbs' => 'normal',
                        'Heart_Anterior_Tricuspid' => 'normal',
                        'Heart_Anterior_Mitral' => 'normal',
                        'Heart_Posterior_Aortic' => 'normal',
                        'Heart_Posterior_Pulmonic' => 'normal',
                        'Heart_Posterior_Erbs' => 'normal',
                        'Heart_Posterior_Tricuspid' => 'normal',
                        'Heart_Posterior_Mitral' => 'normal',
                    ]
                ],
                'lung_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Lung_Anterior_Bronchial_Right' => 'crackles',
                        'Lung_Anterior_Bronchial_Left' => 'crackles',
                        'Lung_Anterior_Bronchovesicular_Right' => 'crackles',
                        'Lung_Anterior_Bronchovesicular_Left' => 'crackles',
                        'Lung_Anterior_Vesicular_Right' => 'crackles',
                        'Lung_Anterior_Vesicular_Left' => 'crackles',
                        'Lung_Posterior_Bronchial_Right' => 'crackles',
                        'Lung_Posterior_Bronchial_Left' => 'crackles',
                        'Lung_Posterior_Bronchovesicular_Right' => 'crackles',
                        'Lung_Posterior_Bronchovesicular_Left' => 'crackles',
                        'Lung_Posterior_Vesicular_Right' => 'crackles',
                        'Lung_Posterior_Vesicular_Left' => 'crackles',
                    ]
                ],
                'eye_exam' => [
                    'rightEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ],
                    'leftEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ]
                ],
                // specialty resolved later
            ],
            [
                'en' => [
                    'name' => 'Heart Failure',
                    'description' => "A condition in which the heart cannot pump enough blood to meet the body's needs. Often results in fluid buildup in the lungs and shortness of breath.",
                ],
                'enabled' => true,
                'heart_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Heart_Anterior_Aortic' => 'normal',
                        'Heart_Anterior_Pulmonic' => 'normal',
                        'Heart_Anterior_Erbs' => 'normal',
                        'Heart_Anterior_Tricuspid' => 'normal',
                        'Heart_Anterior_Mitral' => 'murmur', // Example finding
                        'Heart_Posterior_Aortic' => 'normal',
                        'Heart_Posterior_Pulmonic' => 'normal',
                        'Heart_Posterior_Erbs' => 'normal',
                        'Heart_Posterior_Tricuspid' => 'normal',
                        'Heart_Posterior_Mitral' => 'murmur', // Example finding
                    ]
                ],
                'lung_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Lung_Anterior_Bronchial_Right' => 'crackles', // Example finding
                        'Lung_Anterior_Bronchial_Left' => 'crackles', // Example finding
                        'Lung_Anterior_Bronchovesicular_Right' => 'crackles', // Example finding
                        'Lung_Anterior_Bronchovesicular_Left' => 'crackles', // Example finding
                        'Lung_Anterior_Vesicular_Right' => 'crackles', // Example finding
                        'Lung_Anterior_Vesicular_Left' => 'crackles', // Example finding
                        'Lung_Posterior_Bronchial_Right' => 'crackles', // Example finding
                        'Lung_Posterior_Bronchial_Left' => 'crackles', // Example finding
                        'Lung_Posterior_Bronchovesicular_Right' => 'crackles', // Example finding
                        'Lung_Posterior_Bronchovesicular_Left' => 'crackles', // Example finding
                        'Lung_Posterior_Vesicular_Right' => 'crackles', // Example finding
                        'Lung_Posterior_Vesicular_Left' => 'crackles', // Example finding
                    ]
                ],
                'eye_exam' => [
                    'rightEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ],
                    'leftEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ]
                ],
                // specialty resolved later
            ],
            [
                'en' => [
                    'name' => 'Peptic Ulcer Disease',
                    'description' => 'A mucosal break in the stomach or duodenum due to acid-peptic injury, commonly associated with H. pylori or NSAID use.',
                ],
                'enabled' => true,
                'heart_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Heart_Anterior_Aortic' => 'normal',
                        'Heart_Anterior_Pulmonic' => 'normal',
                        'Heart_Anterior_Erbs' => 'normal',
                        'Heart_Anterior_Tricuspid' => 'normal',
                        'Heart_Anterior_Mitral' => 'normal',
                        'Heart_Posterior_Aortic' => 'normal',
                        'Heart_Posterior_Pulmonic' => 'normal',
                        'Heart_Posterior_Erbs' => 'normal',
                        'Heart_Posterior_Tricuspid' => 'normal',
                        'Heart_Posterior_Mitral' => 'normal',
                    ]
                ],
                'lung_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Lung_Anterior_Bronchial_Right' => 'normal',
                        'Lung_Anterior_Bronchial_Left' => 'normal',
                        'Lung_Anterior_Bronchovesicular_Right' => 'normal',
                        'Lung_Anterior_Bronchovesicular_Left' => 'normal',
                        'Lung_Anterior_Vesicular_Right' => 'normal',
                        'Lung_Anterior_Vesicular_Left' => 'normal',
                        'Lung_Posterior_Bronchial_Right' => 'normal',
                        'Lung_Posterior_Bronchial_Left' => 'normal',
                        'Lung_Posterior_Bronchovesicular_Right' => 'normal',
                        'Lung_Posterior_Bronchovesicular_Left' => 'normal',
                        'Lung_Posterior_Vesicular_Right' => 'normal',
                        'Lung_Posterior_Vesicular_Left' => 'normal',
                    ]
                ],
                'eye_exam' => [
                    'rightEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'sluggish', // Example finding
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ],
                    'leftEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'sluggish', // Example finding
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'increased_cupping', // Example finding
                    ]
                ],
                // specialty resolved later
            ],
            [
                'en' => [
                    'name' => 'Chronic Obstructive Pulmonary Disease (COPD)',
                    'description' => 'A chronic inflammatory lung disease that causes obstructed airflow from the lungs. Symptoms include breathing difficulty, cough, mucus production and wheezing.',
                ],
                'enabled' => true,
                'heart_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Heart_Anterior_Aortic' => 'normal',
                        'Heart_Anterior_Pulmonic' => 'normal',
                        'Heart_Anterior_Erbs' => 'normal',
                        'Heart_Anterior_Tricuspid' => 'normal',
                        'Heart_Anterior_Mitral' => 'normal',
                        'Heart_Posterior_Aortic' => 'normal',
                        'Heart_Posterior_Pulmonic' => 'normal',
                        'Heart_Posterior_Erbs' => 'normal',
                        'Heart_Posterior_Tricuspid' => 'normal',
                        'Heart_Posterior_Mitral' => 'normal',
                    ]
                ],
                'lung_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Lung_Anterior_Bronchial_Right' => 'wheezes', // normalized to match select options
                        'Lung_Anterior_Bronchial_Left' => 'wheezes',
                        'Lung_Anterior_Bronchovesicular_Right' => 'wheezes',
                        'Lung_Anterior_Bronchovesicular_Left' => 'wheezes',
                        'Lung_Anterior_Vesicular_Right' => 'diminished',
                        'Lung_Anterior_Vesicular_Left' => 'diminished',
                        'Lung_Posterior_Bronchial_Right' => 'wheezes',
                        'Lung_Posterior_Bronchial_Left' => 'wheezes',
                        'Lung_Posterior_Bronchovesicular_Right' => 'wheezes',
                        'Lung_Posterior_Bronchovesicular_Left' => 'wheezes',
                        'Lung_Posterior_Vesicular_Right' => 'diminished',
                        'Lung_Posterior_Vesicular_Left' => 'diminished',
                    ]
                ],
                'eye_exam' => [
                    'rightEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ],
                    'leftEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'brisk',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'normal',
                        'fundus' => 'normal',
                    ]
                ],
                // specialty resolved later
            ],
            [
                'en' => [
                    'name' => 'Stroke',
                    'description' => 'Occurs when the blood supply to part of the brain is interrupted or reduced, preventing brain tissue from getting oxygen and nutrients.',
                ],
                'enabled' => true,
                'heart_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Heart_Anterior_Aortic' => 'normal',
                        'Heart_Anterior_Pulmonic' => 'normal',
                        'Heart_Anterior_Erbs' => 'normal',
                        'Heart_Anterior_Tricuspid' => 'normal',
                        'Heart_Anterior_Mitral' => 'normal',
                        'Heart_Posterior_Aortic' => 'normal',
                        'Heart_Posterior_Pulmonic' => 'normal',
                        'Heart_Posterior_Erbs' => 'normal',
                        'Heart_Posterior_Tricuspid' => 'normal',
                        'Heart_Posterior_Mitral' => 'normal',
                    ]
                ],
                'lung_auscultation' => [
                    'auscultation_Landmark_Audioclip' => [
                        'Lung_Anterior_Bronchial_Right' => 'normal',
                        'Lung_Anterior_Bronchial_Left' => 'normal',
                        'Lung_Anterior_Bronchovesicular_Right' => 'normal',
                        'Lung_Anterior_Bronchovesicular_Left' => 'normal',
                        'Lung_Anterior_Vesicular_Right' => 'normal',
                        'Lung_Anterior_Vesicular_Left' => 'normal',
                        'Lung_Posterior_Bronchial_Right' => 'normal',
                        'Lung_Posterior_Bronchial_Left' => 'normal',
                        'Lung_Posterior_Bronchovesicular_Right' => 'normal',
                        'Lung_Posterior_Bronchovesicular_Left' => 'normal',
                        'Lung_Posterior_Vesicular_Right' => 'normal',
                        'Lung_Posterior_Vesicular_Left' => 'normal',
                    ]
                ],
                'eye_exam' => [
                    'rightEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'normal',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'limited',
                        'fundus' => 'normal',
                    ],
                    'leftEye' => [
                        'pupilSize' => 'normal',
                        'pupilReactivity' => 'normal',
                        'conjunctiva' => 'normal',
                        'sclera' => 'normal',
                        'cornea' => 'clear',
                        'eyeMovement' => 'limited',
                        'fundus' => 'normal',
                    ]
                ],
                // specialty resolved later
            ],
        ];

        foreach ($diseases as $disease) {
            // Resolve specialty by EN name mapping; skip if not found
            $enName = $disease['en']['name'] ?? null;
            $specialtyEn = $enName && isset($diseaseToSpecialty[$enName]) ? $diseaseToSpecialty[$enName] : null;
            if (!$specialtyEn) {
                // Skip diseases whose specialty we don't seed (keeps FK consistent with icon-only rule)
                continue;
            }
            $specialtyId = DB::table('specialty_translations')
                ->where('locale', 'en')
                ->where('name', $specialtyEn)
                ->value('specialty_id');
            if (!$specialtyId) {
                // No matching specialty present; skip
                continue;
            }
            // Create base record with non-translatable fields only
            $base = Disease::create([
                'enabled' => $disease['enabled'],
                'heart_auscultation' => $disease['heart_auscultation'],
                'lung_auscultation' => $disease['lung_auscultation'],
                'eye_exam' => $disease['eye_exam'],
                'specialty_id' => $specialtyId,
            ]);

            // EN translation for name and description
            DB::table('disease_translations')->insert([
                'disease_id' => $base->id,
                'locale' => 'en',
                'name' => $disease['en']['name'],
                'description' => $disease['en']['description'],
            ]);

            // Additional translations only for the first disease (Hypertension)
            if ($disease['en']['name'] === 'Hypertension') {
                DB::table('disease_translations')->insert([
                    'disease_id' => $base->id,
                    'locale' => 'pt',
                    'name' => 'Hipertensão',
                    'description' => 'Pressão arterial elevada, condição comum que afeta as artérias. Muitas vezes assintomática, mas pode levar a complicações graves se não tratada.',
                ]);
                DB::table('disease_translations')->insert([
                    'disease_id' => $base->id,
                    'locale' => 'da',
                    'name' => 'Hypertension',
                    'description' => 'Forhøjet blodtryk, en almindelig tilstand der påvirker kroppens arterier. Ofte asymptomatisk, men kan føre til alvorlige komplikationer hvis ubehandlet.',
                ]);
            }
        }
    }
}
