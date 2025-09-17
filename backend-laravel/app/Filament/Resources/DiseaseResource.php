<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DiseaseResource\Pages;
use App\Filament\Resources\DiseaseResource\RelationManagers;
use App\Models\Disease;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DiseaseResource extends Resource
{
    protected static ?string $model = Disease::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';
    
    protected static ?string $navigationLabel = 'Diseases';
    
    protected static ?string $modelLabel = 'Disease';
    
    protected static ?string $pluralModelLabel = 'Diseases';
    protected static ?string $navigationGroup = 'Core';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\Repeater::make('translations')
                            ->relationship('translations')
                            ->label('Translations')
                            ->schema([
                                Forms\Components\Select::make('locale')
                                    ->options([
                                        'en' => 'English',
                                        'pt' => 'Português (Portugal)',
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
                        Forms\Components\Select::make('specialty_id')
                            ->label('Specialty')
                            ->options(function () {
                                $lang = request()->query('lang', 'en');
                                return \App\Models\Specialty::with('translations')->get()->mapWithKeys(function ($s) use ($lang) {
                                    $t = $s->translateFor($lang, 'en');
                                    return [$s->id => ($t['name'] ?? ('#'.$s->id))];
                                })->toArray();
                            })
                            ->required(),
                        Forms\Components\Toggle::make('enabled')
                            ->label('Enabled')
                            ->default(true),
                    ])->columns(2),
                
                Forms\Components\Section::make('Heart Auscultation')
                    ->schema([
                        Forms\Components\Fieldset::make('Anterior Positions')
                            ->schema([
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Anterior_Aortic')
                                    ->label('Aortic')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Anterior_Pulmonic')
                                    ->label('Pulmonic')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Anterior_Erbs')
                                    ->label('Erbs')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Anterior_Tricuspid')
                                    ->label('Tricuspid')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Anterior_Mitral')
                                    ->label('Mitral')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                            ])->columns(2),
                        Forms\Components\Fieldset::make('Posterior Positions')
                            ->schema([
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Posterior_Aortic')
                                    ->label('Aortic')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Posterior_Pulmonic')
                                    ->label('Pulmonic')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Posterior_Erbs')
                                    ->label('Erbs')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Posterior_Tricuspid')
                                    ->label('Tricuspid')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                                Forms\Components\Select::make('heart_auscultation.auscultation_Landmark_Audioclip.Heart_Posterior_Mitral')
                                    ->label('Mitral')
                                    ->options(['normal' => 'Normal', 'murmur' => 'Murmur', 'gallop' => 'Gallop'])
                                    ->default('normal'),
                            ])->columns(2),
                    ]),
                
                Forms\Components\Section::make('Lung Auscultation')
                    ->schema([
                        Forms\Components\Fieldset::make('Anterior Positions')
                            ->schema([
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Anterior_Bronchial_Right')
                                    ->label('Bronchial Right')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Anterior_Bronchial_Left')
                                    ->label('Bronchial Left')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Anterior_Bronchovesicular_Right')
                                    ->label('Bronchovesicular Right')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Anterior_Bronchovesicular_Left')
                                    ->label('Bronchovesicular Left')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Anterior_Vesicular_Right')
                                    ->label('Vesicular Right')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Anterior_Vesicular_Left')
                                    ->label('Vesicular Left')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                            ])->columns(2),
                        Forms\Components\Fieldset::make('Posterior Positions')
                            ->schema([
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Posterior_Bronchial_Right')
                                    ->label('Bronchial Right')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Posterior_Bronchial_Left')
                                    ->label('Bronchial Left')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Posterior_Bronchovesicular_Right')
                                    ->label('Bronchovesicular Right')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Posterior_Bronchovesicular_Left')
                                    ->label('Bronchovesicular Left')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Posterior_Vesicular_Right')
                                    ->label('Vesicular Right')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                                Forms\Components\Select::make('lung_auscultation.auscultation_Landmark_Audioclip.Lung_Posterior_Vesicular_Left')
                                    ->label('Vesicular Left')
                                    ->options(['normal' => 'Normal', 'crackles' => 'Crackles', 'wheezes' => 'Wheezes', 'diminished' => 'Diminished'])
                                    ->default('normal'),
                            ])->columns(2),
                    ]),
                
                Forms\Components\Section::make('Eye Exam')
                    ->schema([
                        Forms\Components\Fieldset::make('Right Eye')
                            ->schema([
                                Forms\Components\Select::make('eye_exam.rightEye.pupilSize')
                                    ->label('Pupil Size')
                                    ->options(['normal' => 'Normal', 'dilated' => 'Dilated', 'constricted' => 'Constricted'])
                                    ->default('normal'),
                                Forms\Components\Select::make('eye_exam.rightEye.pupilReactivity')
                                    ->label('Pupil Reactivity')
                                    ->options(['brisk' => 'Brisk', 'sluggish' => 'Sluggish', 'absent' => 'Absent'])
                                    ->default('brisk'),
                                Forms\Components\Select::make('eye_exam.rightEye.conjunctiva')
                                    ->label('Conjunctiva')
                                    ->options(['normal' => 'Normal', 'injected' => 'Injected', 'pale' => 'Pale'])
                                    ->default('normal'),
                                Forms\Components\Select::make('eye_exam.rightEye.sclera')
                                    ->label('Sclera')
                                    ->options(['normal' => 'Normal', 'icteric' => 'Icteric', 'blue' => 'Blue'])
                                    ->default('normal'),
                                Forms\Components\Select::make('eye_exam.rightEye.cornea')
                                    ->label('Cornea')
                                    ->options(['clear' => 'Clear', 'cloudy' => 'Cloudy', 'ulcerated' => 'Ulcerated'])
                                    ->default('clear'),
                                Forms\Components\Select::make('eye_exam.rightEye.eyeMovement')
                                    ->label('Eye Movement')
                                    ->options(['normal' => 'Normal', 'limited' => 'Limited', 'nystagmus' => 'Nystagmus'])
                                    ->default('normal'),
                                Forms\Components\Select::make('eye_exam.rightEye.fundus')
                                    ->label('Fundus')
                                    ->options(['normal' => 'Normal', 'diabetic_retinopathy' => 'Diabetic Retinopathy', 'hypertensive_retinopathy' => 'Hypertensive Retinopathy'])
                                    ->default('normal'),
                            ])->columns(2),
                        Forms\Components\Fieldset::make('Left Eye')
                            ->schema([
                                Forms\Components\Select::make('eye_exam.leftEye.pupilSize')
                                    ->label('Pupil Size')
                                    ->options(['normal' => 'Normal', 'dilated' => 'Dilated', 'constricted' => 'Constricted'])
                                    ->default('normal'),
                                Forms\Components\Select::make('eye_exam.leftEye.pupilReactivity')
                                    ->label('Pupil Reactivity')
                                    ->options(['brisk' => 'Brisk', 'sluggish' => 'Sluggish', 'absent' => 'Absent'])
                                    ->default('brisk'),
                                Forms\Components\Select::make('eye_exam.leftEye.conjunctiva')
                                    ->label('Conjunctiva')
                                    ->options(['normal' => 'Normal', 'injected' => 'Injected', 'pale' => 'Pale'])
                                    ->default('normal'),
                                Forms\Components\Select::make('eye_exam.leftEye.sclera')
                                    ->label('Sclera')
                                    ->options(['normal' => 'Normal', 'icteric' => 'Icteric', 'blue' => 'Blue'])
                                    ->default('normal'),
                                Forms\Components\Select::make('eye_exam.leftEye.cornea')
                                    ->label('Cornea')
                                    ->options(['clear' => 'Clear', 'cloudy' => 'Cloudy', 'ulcerated' => 'Ulcerated'])
                                    ->default('clear'),
                                Forms\Components\Select::make('eye_exam.leftEye.eyeMovement')
                                    ->label('Eye Movement')
                                    ->options(['normal' => 'Normal', 'limited' => 'Limited', 'nystagmus' => 'Nystagmus'])
                                    ->default('normal'),
                                Forms\Components\Select::make('eye_exam.leftEye.fundus')
                                    ->label('Fundus')
                                    ->options(['normal' => 'Normal', 'diabetic_retinopathy' => 'Diabetic Retinopathy', 'hypertensive_retinopathy' => 'Hypertensive Retinopathy'])
                                    ->default('normal'),
                            ])->columns(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Disease Name')
                    ->sortable()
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
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->getStateUsing(function ($record) {
                        $lang = request()->query('lang', 'en');
                        $t = $record->translateFor($lang, 'en');
                        return $t['description'] ?? null;
                    })
                    ->searchable(query: function ($query, string $search) {
                        $query->whereHas('translations', function ($q) use ($search) {
                            $q->whereRaw('lower(description::text) LIKE ?', ['%'.mb_strtolower($search).'%']);
                        });
                    }),
                Tables\Columns\IconColumn::make('enabled')
                    ->boolean()
                    ->label('Enabled'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('enabled')
                    ->label('Enabled Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->searchDebounce(300);

    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDiseases::route('/'),
            'create' => Pages\CreateDisease::route('/create'),
            'view' => Pages\ViewDisease::route('/{record}'),
            'edit' => Pages\EditDisease::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $lang = request()->query('lang', 'en');
        $locales = array_values(array_unique([$lang, 'en']));

        $routeName = optional(request()->route())->getName();
        $isFormPage = is_string($routeName) && (
            str_contains($routeName, '.create') || str_contains($routeName, '.edit')
        );

        $query = parent::getEloquentQuery()
            ->select([
                'id',
                'enabled',
                'heart_auscultation',
                'lung_auscultation',
                'eye_exam',
                'specialty_id',
            ]);

        if ($isFormPage) {
            // All locales for forms
            $query->with([
                'translations:id,disease_id,locale,name,description',
            ]);
        } else {
            // Filtered locales for listing performance
            $query->with([
                'translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'disease_id', 'locale', 'name', 'description']);
                },
            ]);
        }

        return $query;
    }
}
