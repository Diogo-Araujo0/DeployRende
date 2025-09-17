<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EvaluationCriterionResource\Pages;
use App\Models\EvaluationCriterion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables;

class EvaluationCriterionResource extends Resource
{
    protected static ?string $model = EvaluationCriterion::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard';
    protected static ?string $navigationGroup = 'Evaluation System';
    protected static ?string $navigationLabel = 'Evaluation Criteria';
    protected static ?int $navigationSort = 20;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Repeater::make('translations')
                ->relationship('translations')
                ->label('Translations')
                ->schema([
                    Forms\Components\Select::make('locale')
                        ->options([
                            'en' => 'English',
                            'pt' => 'Português',
                            'tr' => 'Türkçe',
                            'da' => 'Dansk',
                        ])
                        ->required()
                        ->native(true),
                    Forms\Components\TextInput::make('name')
                        ->label('Name')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->maxLength(1000),
                ])
                ->columns(3),
            Forms\Components\Select::make('type')
                ->options([
                    'content' => 'Content',
                    'communication' => 'Communication',
                ])->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
            Tables\Columns\TextColumn::make('name')
                ->label('Name')
                ->searchable(query: function ($query, string $search) {
                    $query->whereHas('translations', function ($q) use ($search) {
                        $q->whereRaw('lower(name::text) LIKE ?', ['%'.mb_strtolower($search).'%']);
                    });
                })
                ->getStateUsing(function ($record) {
                    $lang = request()->query('lang', 'en');
                    $t = $record->translateFor($lang, 'en');
                    return $t['name'] ?? null;
                }),
            Tables\Columns\BadgeColumn::make('type')
                ->colors(['primary' => 'content', 'success' => 'communication'])
                ->formatStateUsing(fn($state) => ucfirst($state)),
            Tables\Columns\TextColumn::make('description')
                ->label('Description')
                ->limit(40)
                ->getStateUsing(function ($record) {
                    $lang = request()->query('lang', 'en');
                    $t = $record->translateFor($lang, 'en');
                    return $t['description'] ?? null;
                }),
        ])
        ->defaultSort('id');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvaluationCriteria::route('/'),
            'create' => Pages\CreateEvaluationCriterion::route('/create'),
            'edit' => Pages\EditEvaluationCriterion::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $lang = request()->query('lang', 'en');
        $locales = array_values(array_unique([$lang, 'en']));

        $routeName = optional(request()->route())->getName();
        $isFormPage = is_string($routeName) && (
            str_contains($routeName, '.create') || str_contains($routeName, '.edit')
        );

        $query = parent::getEloquentQuery()
            ->select(['id', 'type']);

        if ($isFormPage) {
            $query->with([
                'translations:id,evaluation_criterion_id,locale,name,description',
            ]);
        } else {
            $query->with([
                'translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'evaluation_criterion_id', 'locale', 'name', 'description']);
                },
            ]);
        }

        return $query;
    }
}