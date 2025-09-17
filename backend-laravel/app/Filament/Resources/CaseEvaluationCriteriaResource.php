<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CaseEvaluationCriteriaResource\Pages;
use App\Models\CaseEvaluationCriteria;
use App\Models\EvaluationCriterion;
use App\Models\CaseModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables;

class CaseEvaluationCriteriaResource extends Resource
{
    protected static ?string $model = CaseEvaluationCriteria::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard';
    protected static ?string $navigationGroup = 'Evaluation System';
    protected static ?string $navigationLabel = 'Case Criteria';
    protected static ?int $navigationSort = 21;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('case_id')
                ->label('Case')
                ->relationship(name: 'case', titleAttribute: 'id')
                ->getOptionLabelUsing(function ($value) {
                    if (!$value) return null;
                    $lang = request()->query('lang', 'en');
                    $c = \App\Models\CaseModel::query()->with('translations')->find($value);
                    if (!$c) return (string) $value;
                    $t = $c->translateFor($lang, 'en');
                    $title = (string)($t['title_exam'] ?? '');
                    return $title !== '' ? $title : ('OSCE ' . str_pad((string)$c->id, 3, '0', STR_PAD_LEFT));
                })
                ->searchable()
                ->required(),
            Forms\Components\Select::make('evaluation_criteria_id')
                ->label('Criterion')
                ->relationship(name: 'evaluationCriterion', titleAttribute: 'id')
                ->getOptionLabelUsing(function ($value) {
                    if (!$value) return null;
                    $lang = request()->query('lang', 'en');
                    $ec = \App\Models\EvaluationCriterion::query()->with('translations')->find($value);
                    if (!$ec) return (string) $value;
                    $t = $ec->translateFor($lang, 'en');
                    return (string)($t['name'] ?? '');
                })
                ->searchable()
                ->required(),
            Forms\Components\TextInput::make('weight')->numeric()->minValue(0)->maxValue(100)->required(),
            Forms\Components\Textarea::make('evaluation_description')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('case_title_exam_translated')
                ->label('Case')
                ->getStateUsing(function (\App\Models\CaseEvaluationCriteria $record) {
                    $lang = request()->query('lang', 'en');
                    $c = $record->case?->loadMissing('translations');
                    if (!$c) return '';
                    $t = $c->translateFor($lang, 'en');
                    $title = (string)($t['title_exam'] ?? '');
                    return $title !== '' ? $title : ('OSCE ' . str_pad((string)$c->id, 3, '0', STR_PAD_LEFT));
                })
                ->searchable(query: function ($query, string $search) {
                    $query->whereHas('case.translations', function ($q) use ($search) {
                        $q->whereRaw('lower(title_exam::text) LIKE ?', ['%'.mb_strtolower($search).'%']);
                    });
                }),
                Tables\Columns\TextColumn::make('criterion_name_translated')
                ->label('Criterion')
                ->getStateUsing(function (\App\Models\CaseEvaluationCriteria $record) {
                    $lang = request()->query('lang', 'en');
                    $ec = $record->evaluationCriterion?->loadMissing('translations');
                    if (!$ec) return '';
                    $t = $ec->translateFor($lang, 'en');
                    return (string)($t['name'] ?? '');
                })
                ->searchable(query: function ($query, string $search) {
                    $query->whereHas('evaluationCriterion.translations', function ($q) use ($search) {
                        $q->whereRaw('lower(name::text) LIKE ?', ['%'.mb_strtolower($search).'%']);
                    });
                }),
            Tables\Columns\TextColumn::make('weight')->label('Weight')->sortable(),
            Tables\Columns\TextColumn::make('evaluation_description')->label('Description')->limit(60)->toggleable(false),
        ])
        ->defaultSort('id')
        ->searchDebounce(300);

    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCaseEvaluationCriteria::route('/'),
            'create' => Pages\CreateCaseEvaluationCriteria::route('/create'),
            'edit' => Pages\EditCaseEvaluationCriteria::route('/{record}/edit'),
        ];
    }
}