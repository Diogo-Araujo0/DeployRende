<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClinicalSceneResource\Pages;
use App\Models\ClinicalScene;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Support\Locales;

class ClinicalSceneResource extends Resource
{
    protected static ?string $model = ClinicalScene::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Clinical Scenes';
    protected static ?string $modelLabel = 'Clinical Scene';
    protected static ?string $pluralModelLabel = 'Clinical Scenes';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Core';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Repeater::make('translations')
                    ->relationship('translations')
                    ->label('Translations')
                    ->schema([
                        Forms\Components\Select::make('locale')
                            ->options(Locales::options())
                            ->required()
                            ->native(false),
                        Forms\Components\TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->maxLength(1000),
                    ])
                    ->columns(3),
                Forms\Components\TextInput::make('scene_id')
                    ->required()
                    ->unique(ClinicalScene::class, 'scene_id', ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\Toggle::make('enabled')
                    ->label('Enabled')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable()
                    ->getStateUsing(function ($record) {
                        $lang = request()->query('lang', 'en');
                        // translateFor is strict (no fallback), so manually fallback to EN, then scene_id
                        $tLang = $record->translateFor($lang);
                        if (!empty($tLang['name'])) {
                            return $tLang['name'];
                        }
                        $tEn = $record->translateFor('en');
                        return $tEn['name'] ?? ($record->scene_id ?? null);
                    }),
                Tables\Columns\TextColumn::make('scene_id')
                    ->label('Scene ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(80)
                    ->wrap()
                    ->getStateUsing(function ($record) {
                        $lang = request()->query('lang', 'en');
                        // translateFor is strict (no fallback), so manually fallback to EN
                        $tLang = $record->translateFor($lang);
                        if (!empty($tLang['description'])) {
                            return $tLang['description'];
                        }
                        $tEn = $record->translateFor('en');
                        return $tEn['description'] ?? null;
                    }),
                Tables\Columns\IconColumn::make('enabled')
                    ->boolean()
                    ->label('Enabled'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('enabled')
                    ->label('Status')
                    ->boolean()
                    ->trueLabel('Enabled only')
                    ->falseLabel('Disabled only')
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClinicalScenes::route('/'),
            'create' => Pages\CreateClinicalScene::route('/create'),
            'view' => Pages\ViewClinicalScene::route('/{record}'),
            'edit' => Pages\EditClinicalScene::route('/{record}/edit'),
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
            ->select(['id', 'scene_id', 'enabled']);

        if ($isFormPage) {
            // Load all translations on forms
            $query->with([
                'translations:id,clinical_scene_id,locale,name,description',
            ]);
        } else {
            // Filter locales for listing performance
            $query->with([
                'translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'clinical_scene_id', 'locale', 'name', 'description']);
                },
            ]);
        }

        return $query;
    }
}
