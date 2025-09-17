<?php

namespace App\Filament\Resources\CaseEvaluationResource\Pages;

use App\Filament\Resources\CaseEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCaseEvaluation extends EditRecord
{
    protected static string $resource = CaseEvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
} 