<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EvaluationCriterion;

class EvaluationCriteriaTableSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = [
            // Content Completeness (8)
            [
                'name' => 'Chief Complaint',
                'type' => 'content',
                'description' => 'Captures the patient\'s primary reason for the visit, expressed in their own words. The student should prompt the patient to articulate what brought them in, prioritizing their perspective and phrasing. Duration or context should be recorded when naturally offered.'
            ],
            [
                'name' => 'History of Present Illness',
                'type' => 'content',
                'description' => 'Gather a detailed and structured account of the main symptom or issue. This includes onset, location, duration, character, aggravating/relieving factors, timing, and context. The student should explore progression over time and its functional impact on the patient.'
            ],
            [
                'name' => 'Associated Symptoms',
                'type' => 'content',
                'description' => 'Identifies other symptoms that co-occur with or may be linked to the chief complaint. The student should explore related organ systems or syndromes, including both positive findings (what is present) and negatives (what is notably absent), helping to narrow differential diagnoses.'
            ],
            [
                'name' => 'Past Medical History',
                'type' => 'content',
                'description' => 'Reviews previous diagnoses, surgeries, hospitalizations, and long-term conditions. The student should explore chronic illnesses (e.g., diabetes, hypertension), infectious diseases, immunizations, and psychiatric history when relevant.'
            ],
            [
                'name' => 'Medications / Allergies',
                'type' => 'content',
                'description' => 'Elicits all current medications, including prescriptions, over-the-counter drugs, supplements, and herbal remedies. Also documents known drug or food allergies, with specific attention to the type of reaction (e.g., rash, anaphylaxis, intolerance).'
            ],
            [
                'name' => 'Family History',
                'type' => 'content',
                'description' => 'Explores the health status of first-degree relatives (parents, siblings, children) and any familial or genetic diseases (e.g., heart disease, cancer, diabetes). The student should identify hereditary risk patterns or relevant health trends in the family.'
            ],
            [
                'name' => 'Social History',
                'type' => 'content',
                'description' => 'Investigates the patient\'s social and lifestyle context, including smoking, alcohol, recreational drug use, occupation, housing situation, marital status, and social support systems. May also include travel, sexual history, and diet depending on case relevance.'
            ],
            [
                'name' => 'Systemic Review',
                'type' => 'content',
                'description' => 'A structured inquiry into symptoms across major body systems (e.g., cardiovascular, respiratory, gastrointestinal, neurological, genitourinary, musculoskeletal). The goal is to uncover coexisting or unrelated health issues that may have diagnostic significance.'
            ],
            // Communication & Interpersonal Skills (6)
            [
                'name' => 'Rapport Building',
                'type' => 'communication',
                'description' => 'The student\'s ability to establish a trusting, respectful, and cooperative relationship with the patient early and throughout the interaction.'
            ],
            [
                'name' => 'Active Listening',
                'type' => 'communication',
                'description' => 'Demonstrates attentiveness through verbal acknowledgments, appropriate follow-up questions, and non-verbal cues that reflect understanding of the patient\'s statements.'
            ],
            [
                'name' => 'Empathy',
                'type' => 'communication',
                'description' => 'Recognizes and responds appropriately to the patient\'s emotional state, concerns, and experiences with supportive and compassionate language or tone.'
            ],
            [
                'name' => 'Clarity of Questions',
                'type' => 'communication',
                'description' => 'Uses clear, concise, and appropriately structured questions that are easy for the patient to understand without medical jargon or ambiguity.'
            ],
            [
                'name' => 'Professionalism',
                'type' => 'communication',
                'description' => 'Maintains respectful, courteous, and ethical behavior, including appropriate tone, demeanor, and adherence to patient confidentiality and consent principles.'
            ],
            [
                'name' => 'Logical Flow of Conversation',
                'type' => 'communication',
                'description' => 'Organize the interview in a coherent and progressive sequence, smoothly transitioning between topics while maintaining focus and relevance.'
            ],
        ];

        foreach ($criteria as $c) {
            // Create base record with non-translatable fields only
            $ec = EvaluationCriterion::create([
                'type' => $c['type'],
            ]);

            // EN translation for name and description
            \Illuminate\Support\Facades\DB::table('evaluation_criterion_translations')->insert([
                'evaluation_criterion_id' => $ec->id,
                'locale' => 'en',
                'name' => $c['name'],
                'description' => $c['description'],
            ]);

            // Additional translations only for the first criterion created (standardized locales)
            if ($c['name'] === 'Chief Complaint') {
                \Illuminate\Support\Facades\DB::table('evaluation_criterion_translations')->insert([
                    'evaluation_criterion_id' => $ec->id,
                    'locale' => 'pt',
                    'name' => 'Queixa Principal',
                    'description' => 'Capta o motivo principal da visita expresso nas palavras do doente.',
                ]);
                \Illuminate\Support\Facades\DB::table('evaluation_criterion_translations')->insert([
                    'evaluation_criterion_id' => $ec->id,
                    'locale' => 'da',
                    'name' => 'Hovedklage',
                    'description' => 'Indfanger patientens primære årsag til besøget, udtrykt med egne ord.',
                ]);
            }
        }
    }
}
