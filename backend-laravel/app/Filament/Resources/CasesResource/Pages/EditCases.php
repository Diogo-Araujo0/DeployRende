<?php

namespace App\Filament\Resources\CasesResource\Pages;

use App\Filament\Resources\CasesResource;
use App\Models\EvaluationCriterion;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCases extends EditRecord
{
    protected static string $resource = CasesResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Remover qualquer referência a $data['caseDetail'], $case->caseDetail, etc.
        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Select all criteria of a section (content|communication) in the current form state.
     */
    public function selectAllCriteria(string $section): void
    {
        $type = $section === 'communication' ? 'communication' : 'content';
        $ids = EvaluationCriterion::query()->where('type', $type)->pluck('id');

        if (! isset($this->data['evaluation_criteria']) || ! is_array($this->data['evaluation_criteria'])) {
            $this->data['evaluation_criteria'] = [];
        }

        foreach ($ids as $id) {
            $currentImportance = $this->data['evaluation_criteria'][$id]['importance'] ?? 3;
            $this->data['evaluation_criteria'][$id]['selected'] = true;
            $this->data['evaluation_criteria'][$id]['importance'] = $currentImportance ?: 3;
        }
        // Ensure form inputs reflect new state
        $this->form->fill($this->data);
    }

    /**
     * Clear all criteria selections of a section (content|communication).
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
    }
}
