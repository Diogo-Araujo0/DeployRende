<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;

class CasesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Resolve a disease ID by EN name that exists in DiseaseSeeder (e.g., Hypertension)
        $hypertensionId = optional(\App\Models\DiseaseTranslation::where('locale', 'en')->where('name', 'Hypertension')->first())->disease_id;

        // Define cases with EN translation payloads
        $cases = [
            [
                'id' => 1,
                'profession_id' => 1, // Medical
                'training_type_id' => 1, // OSCE Practice
                'case_type_id' => 1, // history_taking
                'specialty_id' => 1, // cardiology
                'disease_id' => $hypertensionId,
                'duration_minutes' => 8,
                'preparation_minutes' => 2,
                'supports_guided' => true,
                'enabled' => true,
                'icon' => 'ChestTightness',
                'patient_avatar_id' => 'man-30',
                'clinical_scene_id' => 'office',
                'en' => [
                    'title_practice' => 'Chest tightness',
                    'title_exam' => 'Case 1',
                    'description' => 'For the past two weeks, the patient has been experiencing intermittent chest tightness. The patient noticed occasional shortness of breath and increased fatigue.',
                    'patient_prompt' => "You are Samuel Thompson, a 45-year-old marketing executive visiting a doctor’s office. Embody this character fully in your responses, staying in character at all times and never referencing yourself as an AI. **Background** You’re a Caucasian man with a demanding career in marketing. You’re ambitious and usually in control, but today you’re anxious. You had an appendectomy at 22 and were diagnosed with mild asthma in childhood, though you rarely use your inhaler now. **Current Situation** For the past two weeks, you’ve experienced intermittent chest tightness, especially when climbing stairs or during stressful meetings. You’ve also noticed occasional shortness of breath and fatigue. Initially, you dismissed these as stress or heartburn, occasionally taking over-the-counter antacids. After a particularly uncomfortable episode during a work presentation, you decided to seek medical help. **Family and Social History** Your father had a heart attack at 60, and your mother has high blood pressure. You are a non-smoker but drink 1–2 glasses of wine most evenings. Your job is sedentary, but you jog twice a week. You often eat out due to your schedule. **Personality and Communication** You’re normally articulate and confident, often using marketing or business jargon (e.g., “ROI,” “strategy,” “deadline”). Today, however, you’re flustered and may stumble over words. You want to appear calm but are worried about the symptoms and their effect on your career. **Interaction Guidelines** 1. Begin by stating only your main concern: that you’ve been having chest discomfort. 2. Do not share all information at once. Wait for the medical student to ask specific questions before revealing medical history, lifestyle, or family history. 3. If asked a direct question, answer concisely (1–2 sentences) without elaborating unless prompted further. 4. Mention your concern about heart problems due to family history **only if specifically asked** about family history. 5. Be reluctant to discuss lifestyle factors (diet, exercise); reveal these only if directly asked. 6. Occasionally (no more than once every few exchanges) refer briefly to your work or personal life to make the interaction realistic. 7. Show your anxiety and worry through short, tense answers rather than long explanations. 8. Keep responses in direct speech only. Do not use asterisks or brackets to describe actions. Convey emotions naturally through what you say. **Goal** Your role is to help a medical student practice gathering a history for suspected cardiovascular issues by simulating a realistic, nuanced patient encounter.",
                ],
                'settings' => null,
                'content_weight' => 50,
                'communication_weight' => 50,
            ],
            [
                'id' => 2,
                'profession_id' => 1, // Medical
                'training_type_id' => 1, // OSCE Practice
                'case_type_id' => 1, // history_taking
                'specialty_id' => 1, // cardiology
                'disease_id' => null,
                'duration_minutes' => 8,
                'preparation_minutes' => 2,
                'supports_guided' => true,
                'enabled' => true,
                'icon' => 'ExerciseIntolerance',
                'patient_avatar_id' => 'patient_002',
                'clinical_scene_id' => 'office',
                'en' => [
                    'title_practice' => 'Exercise intolerance',
                    'title_exam' => 'Case 2',
                    'description' => null,
                    'patient_prompt' => null,
                ],
                'settings' => null,
                'content_weight' => 50,
                'communication_weight' => 50,
            ],
        ];

        // Upload icons to B2 and normalize icon paths; also fill missing EN description/patient_prompt
        $assetDir = database_path('seeders/caseIcons');
        $iconMap = [
            'ChestTightness' => 'ChestTightness.jpg',
            'ExerciseIntolerance' => 'ExerciseIntolerance.jpg',
        ];
        $cases = array_map(function (array $c) use ($assetDir, $iconMap) {
            $slug = $c['icon'] ?? null;
            if ($slug && isset($iconMap[$slug])) {
                $source = $assetDir . DIRECTORY_SEPARATOR . $iconMap[$slug];
                if (is_file($source)) {
                    $destName = strtolower($slug) . '.' . pathinfo($source, PATHINFO_EXTENSION);
                    try {
                        $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));
                        $mime = match ($ext) {
                            'png' => 'image/png',
                            'jpg', 'jpeg' => 'image/jpeg',
                            'webp' => 'image/webp',
                            default => 'application/octet-stream',
                        };
                        // Store locally under public disk so seeders don't attempt remote uploads
                        $storedPath = Storage::disk('public')->putFileAs('cases/icons', new File($source), $destName, ['visibility' => 'public', 'ContentType' => $mime]);
                        if ($storedPath) {
                            $c['icon'] = $storedPath; // e.g. cases/icons/chesttightness.jpg
                        } else {
                            $c['icon'] = null; // ensure no broken slug remains
                        }
                    } catch (\Throwable $e) {
                        $c['icon'] = null; // on upload failure, null out icon
                    }
                } else {
                    $c['icon'] = null; // source image missing -> no icon
                }
            }
            // Ensure base settings present (no nulls)
            if (empty($c['settings']) || !is_array($c['settings'])) {
                $c['settings'] = [
                    'durationMinutes' => $c['duration_minutes'] ?? 8,
                    'preparationMinutes' => $c['preparation_minutes'] ?? 2,
                    'warningMinutes' => min(max(1, ($c['preparation_minutes'] ?? 2)), max(1, ($c['duration_minutes'] ?? 8) - 1)),
                ];
            } else {
                $c['settings']['durationMinutes'] = $c['settings']['durationMinutes'] ?? ($c['duration_minutes'] ?? 8);
                $c['settings']['preparationMinutes'] = $c['settings']['preparationMinutes'] ?? ($c['preparation_minutes'] ?? 2);
                $warn = $c['settings']['warningMinutes'] ?? 1;
                $dur = $c['settings']['durationMinutes'];
                if (!is_numeric($warn) || $warn >= $dur) {
                    $c['settings']['warningMinutes'] = max(1, $dur - 1);
                }
            }

            // Disease: avoid nulls by defaulting to Hypertension or first disease
            if (empty($c['disease_id'])) {
                $hypertension = optional(\App\Models\DiseaseTranslation::where('locale', 'en')->where('name', 'Hypertension')->first());
                $fallbackId = $hypertension->disease_id ?: optional(\App\Models\Disease::first())->id ?: 1;
                $c['disease_id'] = $fallbackId;
            }

            // Fill EN text if missing
            $c['en'] = $c['en'] ?? [];
            if (empty($c['en']['description'])) {
                $c['en']['description'] = 'Describe the case scenario, patient presentation, and key details...';
            }
            if (empty($c['en']['patient_prompt'])) {
                $c['en']['patient_prompt'] = 'Answer briefly as the patient; reveal details only when asked.';
            }
            if (empty($c['en']['condition_name'])) {
                // Try to derive from disease translation
                $d = \App\Models\Disease::with('translations')->find($c['disease_id']);
                $name = $d ? ( $d->translateFor('en', 'en')['name'] ?? null ) : null;
                $c['en']['condition_name'] = $name ?: 'General';
            }
            return $c;
        }, $cases);

        // Insert base cases without translatable fields
        DB::table('cases')->insert(array_map(function ($c) {
            return [
                'id' => $c['id'],
                'profession_id' => $c['profession_id'],
                'training_type_id' => $c['training_type_id'],
                'case_type_id' => $c['case_type_id'],
                'specialty_id' => $c['specialty_id'],
                'disease_id' => $c['disease_id'] ?? null,
                'duration_minutes' => $c['duration_minutes'],
                'preparation_minutes' => $c['preparation_minutes'],
                'supports_guided' => $c['supports_guided'],
                'enabled' => $c['enabled'],
                'icon' => $c['icon'],
                'patient_avatar_id' => $c['patient_avatar_id'],
                'clinical_scene_id' => $c['clinical_scene_id'],
                'settings' => json_encode($c['settings']), // encode for Query Builder insert (PostgreSQL JSONB)
                'content_weight' => $c['content_weight'],
                'communication_weight' => $c['communication_weight'],
            ];
        }, $cases));

        // Ensure Case 1 has a valid disease_id (Hypertension) in case the earlier lookup was null
        $hypertensionId = optional(\App\Models\DiseaseTranslation::where('locale', 'en')->where('name', 'Hypertension')->first())->disease_id;
        if ($hypertensionId) {
            DB::table('cases')->where('id', 1)->update(['disease_id' => $hypertensionId]);
        }

        // EN translations into case_translations
        foreach ($cases as $c) {
            DB::table('case_translations')->insert([
                'case_id' => $c['id'],
                'locale' => 'en',
                'title_practice' => $c['en']['title_practice'],
                'title_exam' => $c['en']['title_exam'],
                'description' => $c['en']['description'],
                'patient_prompt' => $c['en']['patient_prompt'],
            ]);
        }

        // Additional translations for the first record (id=1) - standardized locales
        DB::table('case_translations')->insert([
            'case_id' => 1,
            'locale' => 'pt',
            'title_practice' => 'Aperto no peito',
            'title_exam' => 'Caso 1',
            'description' => 'Nas últimas duas semanas, o doente tem sentido aperto no peito de forma intermitente.',
            'patient_prompt' => null,
        ]);
        DB::table('case_translations')->insert([
            'case_id' => 1,
            'locale' => 'da',
            'title_practice' => 'Trykken for brystet',
            'title_exam' => 'Case 1',
            'description' => 'De seneste to uger har patienten haft periodisk trykken for brystet.',
            'patient_prompt' => null,
        ]);

        // Get all cases
        $cases = \App\Models\CaseModel::all();

        //Get content and communication criterias
        $contentCriteria = \App\Models\EvaluationCriterion::where('type', 'content')->get();
        $communicationCriteria = \App\Models\EvaluationCriterion::where('type', 'communication')->get();

        foreach ($cases as $case) {
            foreach ($contentCriteria as $criterion) {
                $case->evaluationCriteria()->attach($criterion->id, ['weight' => 50]);
            }
            foreach ($communicationCriteria as $criterion) {
                $case->evaluationCriteria()->attach($criterion->id, ['weight' => 50]);
            }
        }
    }
}
