<?php

namespace App\Filament\Resources\CaseEvaluationResource\Pages;

use App\Filament\Resources\CaseEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCaseEvaluation extends ViewRecord
{
    protected static string $resource = CaseEvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
} 