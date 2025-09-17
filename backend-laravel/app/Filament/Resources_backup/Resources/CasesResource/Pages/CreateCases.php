<?php

namespace App\Filament\Resources\CasesResource\Pages;

use App\Filament\Resources\CasesResource;
use App\Models\EvaluationCriterion;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Facades\Log;

class CreateCases extends CreateRecord
{
    protected static string $resource = CasesResource::class;

    public function getFormActionsAlignment(): Alignment
    {
        return Alignment::Right;
    }

    /**
     * Mutates the form data before creating the record.
     * This is the recommended place to handle complex data manipulation
     * that should happen before the record is saved.
     *
     * @param array $data The form data to be mutated.
     * @return array The mutated form data.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Garantir que patient_avatar_id seja preenchido a partir do picker
        if (isset($data['patient_avatar_id_table'])) {
            $data['patient_avatar_id'] = $data['patient_avatar_id_table'];
        }

        // Map settings.* form fields into base columns
        // duration_minutes, preparation_minutes are required in DB
        if (isset($data['settings']) && is_array($data['settings'])) {
            $data['duration_minutes'] = $data['settings']['durationMinutes'] ?? ($data['duration_minutes'] ?? null);
            $data['preparation_minutes'] = $data['settings']['preparationMinutes'] ?? ($data['preparation_minutes'] ?? null);
            // Keep settings JSON as-is (still useful for warningMinutes etc.)
        }

        // Remove translatable fields from base payload; they will go to case_translations
        // Keep them temporarily in a namespaced key so handleRecordCreation can use them
        $translation = [
            'title_practice' => $data['title_practice'] ?? null,
            'title_exam' => $data['title_exam'] ?? null,
            'description' => $data['description'] ?? null,
            'patient_prompt' => $data['patient_prompt'] ?? null,
        ];
        $data['_translation'] = $translation;
        unset($data['title_practice'], $data['title_exam'], $data['description'], $data['patient_prompt']);

        // Check if 'evaluation_criteria' exists and is an array
        if (!isset($data['evaluation_criteria']) || !is_array($data['evaluation_criteria'])) {
            return $data;
        }

        $evaluationCriteriaData = $data['evaluation_criteria'];

        // Preload criterion types to avoid N+1 and split by type
        $ids = array_keys($evaluationCriteriaData);
        $typesById = \App\Models\EvaluationCriterion::query()
            ->whereIn('id', $ids)
            ->pluck('type', 'id');

        $contentCriteria = collect($evaluationCriteriaData)
            ->filter(fn ($item, $id) => ($typesById[$id] ?? null) === 'content')
            ->toArray();
        $communicationCriteria = collect($evaluationCriteriaData)
            ->filter(fn ($item, $id) => ($typesById[$id] ?? null) === 'communication')
            ->toArray();

        // Calculate weights for content criteria (only among selected)
        $contentSelected = collect($contentCriteria)->filter(fn ($item) => ($item['selected'] ?? false));
        $contentTotalImportance = $contentSelected->sum(function ($item) {
            return (int) ($item['importance'] ?? 0);
        });
        foreach ($contentCriteria as $id => $item) {
            if (($item['selected'] ?? false) && $contentTotalImportance > 0) {
                $weight = ((int) ($item['importance'] ?? 0) / $contentTotalImportance) * 100;
                $data['evaluation_criteria'][$id]['weight'] = round($weight, 2);
            } else {
                $data['evaluation_criteria'][$id]['weight'] = 0;
            }
        }

        // Calculate weights for communication criteria (only among selected)
        $communicationSelected = collect($communicationCriteria)->filter(fn ($item) => ($item['selected'] ?? false));
        $communicationTotalImportance = $communicationSelected->sum(function ($item) {
            return (int) ($item['importance'] ?? 0);
        });
        foreach ($communicationCriteria as $id => $item) {
            if (($item['selected'] ?? false) && $communicationTotalImportance > 0) {
                $weight = ((int) ($item['importance'] ?? 0) / $communicationTotalImportance) * 100;
                $data['evaluation_criteria'][$id]['weight'] = round($weight, 2);
            } else {
                $data['evaluation_criteria'][$id]['weight'] = 0;
            }
        }

        return $data;
    }
    
    /**
     * Handles the creation of the record. This is a crucial method
     * for saving the record and its relationships in a single transaction.
     *
     * @param array $data The form data.
     * @return \Illuminate\Database\Eloquent\Model
     */
    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $evaluationCriteria = $data['evaluation_criteria'] ?? [];
        unset($data['evaluation_criteria']);

        // Extract translation payload prepared in mutate step
        $translation = $data['_translation'] ?? null;
        unset($data['_translation']);

        // TEMP LOGGING: inspect icon payload shape
        \Log::info('CreateCases submit - incoming data keys', [
            'keys' => array_keys($data),
        ]);
        \Log::info('CreateCases submit - icon payload', [
            'icon' => $data['icon'] ?? null,
            'icon_type' => isset($data['icon']) ? gettype($data['icon']) : null,
            'icon_path' => $data['icon_path'] ?? null,
        ]);

        // Normalize icon: sometimes FileUpload can provide an array; we want a single string path
        if (isset($data['icon']) && is_array($data['icon'])) {
            $data['icon'] = $data['icon'][0] ?? null;
        }

        // Prefer icon_path if available (persisted path from afterStateUpdated)
        if (empty($data['icon']) && !empty($data['icon_path'])) {
            $data['icon'] = $data['icon_path'];
        }

        // Ensure icon is present at submit time (allow wizard to advance during upload)
        if (empty($data['icon'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'icon' => 'Icon is required. Please wait for the upload to complete before submitting.',
            ]);
        }

        // Create the case record first without the evaluation criteria data
        $case = static::getModel()::create($data);

        // Create translation row for current locale
        if ($translation) {
            $locale = request()->query('lang', 'en');
            $titlePractice = $translation['title_practice'] ?? '';
            $titleExam = $translation['title_exam'] ?? '';
            if (empty($titleExam)) {
                // Auto-generate Exam Title based on created case id
                $titleExam = 'OSCE ' . str_pad((string) $case->id, 3, '0', STR_PAD_LEFT);
            }
            \DB::table('case_translations')->insert([
                'case_id' => $case->id,
                'locale' => $locale,
                'title_practice' => $titlePractice,
                'title_exam' => $titleExam,
                'description' => $translation['description'] ?? null,
                'patient_prompt' => $translation['patient_prompt'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Prepare the data for the sync operation
        $caseEvaluationCriteriaData = [];
        foreach ($evaluationCriteria as $criterionId => $item) {
            if (isset($item['selected']) && $item['selected']) {
                $caseEvaluationCriteriaData[$criterionId] = ['weight' => $item['weight'] ?? 0];
            }
        }

        // Sync the evaluation criteria with the case record
        $case->evaluationCriteria()->sync($caseEvaluationCriteriaData);

        return $case;
    }

    /**
     * Select all criteria of a section (content|communication) in the current form state.
     */
    public function selectAllCriteria(string $section): void
    {
        $type = $section === 'communication' ? 'communication' : 'content';
        $ids = EvaluationCriterion::query()->where('type', $type)->pluck('id');

        // Ensure array exists
        if (! isset($this->data['evaluation_criteria']) || ! is_array($this->data['evaluation_criteria'])) {
            $this->data['evaluation_criteria'] = [];
        }

        foreach ($ids as $id) {
            $currentImportance = $this->data['evaluation_criteria'][$id]['importance'] ?? 3; // default mid
            $this->data['evaluation_criteria'][$id]['selected'] = true;
            $this->data['evaluation_criteria'][$id]['importance'] = $currentImportance ?: 3;
        }
        // Ensure form inputs reflect new state
        $this->form->fill($this->data);
        $this->dispatch('$refresh');
    }

    /**
     * Clear all criteria of a section (content|communication) from selection.
     */
    public function clearAllCriteria(string $section): void
    {
        $type = $section === 'communication' ? 'communication' : 'content';
        $ids = EvaluationCriterion::query()->where('type', $type)->pluck('id');

        if (! isset($this->data['evaluation_criteria']) || ! is_array($this->data['evaluation_criteria'])) {
            return;
        }

        foreach ($ids as $id) {
            $this->data['evaluation_criteria'][$id]['selected'] = false;
        }
        // Ensure form inputs reflect new state
        $this->form->fill($this->data);
        $this->dispatch('$refresh');
    }
    
    /**
     * Gets the URL to redirect to after a successful creation.
     *
     * @return string The redirect URL.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
