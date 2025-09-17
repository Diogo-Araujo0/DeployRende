<?php

namespace App\Filament\Resources\PatientResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Resources\RelationManagers\RelationManager;
use App\Models\CaseModel;

class CasesRelationManager extends RelationManager
{
    protected static string $relationship = 'cases';
    protected static ?string $title = 'Cases';
    protected static ?string $recordTitleAttribute = 'title';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            // (Optional) Add fields if inline editing is needed
        ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_practice_translated')
                    ->label('Practice Title')
                    ->getStateUsing(function (CaseModel $record) {
                        $lang = request()->query('lang', 'en');
                        $t = $record->translateFor($lang, 'en');
                        return (string)($t['title_practice'] ?? '');
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title_exam_translated')
                    ->label('Exam Title')
                    ->getStateUsing(function (CaseModel $record) {
                        $lang = request()->query('lang', 'en');
                        $t = $record->translateFor($lang, 'en');
                        return (string)($t['title_exam'] ?? '');
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('case_type_translated')
                    ->label('Type')
                    ->getStateUsing(function (CaseModel $record) {
                        $lang = request()->query('lang', 'en');
                        $ct = $record->caseType?->loadMissing('translations');
                        if (!$ct) return '';
                        $t = $ct->translateFor($lang, 'en');
                        return (string)($t['name'] ?? '');
                    })
                    ->sortable(),
                Tables\Columns\IconColumn::make('enabled')->boolean()->label('Active'),
                Tables\Columns\TextColumn::make('duration_minutes')->label('Duration (min)'),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
