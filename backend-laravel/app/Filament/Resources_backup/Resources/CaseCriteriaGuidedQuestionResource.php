<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CaseCriteriaGuidedQuestionResource\Pages;
use App\Models\CaseCriteriaGuidedQuestion;
use App\Models\CaseEvaluationCriteria;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables;

class CaseCriteriaGuidedQuestionResource extends Resource
{
    protected static ?string $model = CaseCriteriaGuidedQuestion::class;
    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationGroup = 'Evaluation System';
    protected static ?string $navigationLabel = 'Criteria Guided Questions';
    protected static ?int $navigationSort = 22;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('case_evaluation_criteria_id')
                ->label('Case Criterion')
                ->relationship('caseEvaluationCriteria', 'id')
                ->required(),
            Forms\Components\TextInput::make('question_text')->required()->maxLength(255),
            Forms\Components\TextInput::make('display_order')->numeric()->minValue(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
            Tables\Columns\TextColumn::make('caseEvaluationCriteria.id')->label('Case Criterion'),
            Tables\Columns\TextColumn::make('question_text')->limit(60),
            Tables\Columns\TextColumn::make('display_order'),
        ])
        ->defaultSort('id');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCaseCriteriaGuidedQuestions::route('/'),
            'create' => Pages\CreateCaseCriteriaGuidedQuestion::route('/create'),
            'edit' => Pages\EditCaseCriteriaGuidedQuestion::route('/{record}/edit'),
        ];
    }
}