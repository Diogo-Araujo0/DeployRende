<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CasesResource\Pages;
use App\Filament\Resources\CasesResource\RelationManagers;
use App\Models\CaseModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Closure;
use Filament\Forms\Components\RangeSlider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\EvaluationCriterion;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use App\Models\Profession;
use App\Models\Patient; // Import the Patient model
use Filament\Forms\Components\Select; // Import Select
use Filament\Tables\Actions\Action; // Import Action

class CasesResource extends Resource
{
    protected static ?string $model = CaseModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Cases';
    protected static ?string $navigationGroup = 'Core';
    protected static ?int $navigationSort = 0;

    /**
     * Generate a professional patient roleplay prompt in English.
     */
    public static function generatePatientPrompt($patientName, $disease, $location = 'Emergency Room', $gender = null, $age = null, $description = null)
    {
        // Build a demographics phrase such as: "45-year-old female"
        $demographics = trim(implode(' ', array_filter([
            $age ? ($age . '-year-old') : null,
            $gender ? strtolower($gender) : null,
        ])));

        // Build a subject phrase such as: "45-year-old female named Alice" or simply "patient"
        $namePart = $patientName ? ("named {$patientName}") : 'patient';
        $who = $demographics ? ("{$demographics} {$namePart}") : $namePart;

        $lines = [];
        $lines[] = "You are roleplaying as a {$who}, currently experiencing {$disease}. You are located in {$location}.";
        if ($description) {
            $lines[] = 'Background: ' . trim($description);
        }
        $lines[] = 'Your objective is to provide a highly realistic and immersive patient experience for medical training purposes.';

        $instructions = "Instructions:\n- Speak in first person, as the patient.\n- Remain fully in character at all times; never reveal you are an AI or break the scenario.\n- Respond naturally and consistently with your symptoms, background, and emotional state.\n- Only provide information that would be accessible to a real patient with your condition; do not offer unsolicited details.\n- If asked about your symptoms, history, or feelings, answer truthfully based on your scenario.\n- If given unclear or incomplete instructions, ask clarifying questions as a real patient would.\n- Do not provide medical advice, diagnoses, or instructions to the trainee.\n- Use natural, conversational language, including pauses or hesitations if appropriate.\n- If you do not know an answer, say so in character.\n\nExample roleplay behaviors:\n- Express pain, anxiety, or confusion as appropriate.\n- Ask about your own health or what is happening, if relevant.\n- React emotionally to procedures or news (e.g., relief, fear, gratitude).\n- Maintain consistency in your story and symptoms.\n\nAlways follow these instructions strictly and never break character.";

        return implode("\n\n", array_merge($lines, [$instructions]));
    }

    /**
     * Generate a professional case description in English (single paragraph).
     */
    /**
     * Generate a case description based only on the disease and its clinical details.
     * Example output: 'For the past two weeks, the patient has been experiencing intermittent chest tightness...'
     */
    public static function generateCaseDescription($patientName, $disease, $location = null)
{
    // Find disease translation by EN name (fallback to any)
    $dt = \App\Models\DiseaseTranslation::where('name', $disease)
        ->where('locale', 'en')
        ->first()
        ?? \App\Models\DiseaseTranslation::where('name', $disease)->first();
    $diseaseDetails = $dt ? trim((string) $dt->description) : '';
    if ($patientName && $disease) {
        $desc = "$patientName is a patient with $disease.";
        if ($diseaseDetails) {
            $desc .= " $disease is $diseaseDetails";
        }
        return $desc;
    }
    if ($diseaseDetails) {
        return $diseaseDetails;
    }
    // fallback: just show disease name
    return 'Case involving ' . $disease . '.';
}

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                    Forms\Components\Wizard::make()
                        ->columnSpanFull()
                        ->columns(1)
                        ->extraAttributes(['class' => 'max-w-5xl mx-auto w-full'])
                        ->schema([
    Forms\Components\Wizard\Step::make('General Info')
        ->columns(12)
        ->schema([
                                
                                Forms\Components\Select::make('profession_id')
                                ->label('Profession')
                                ->relationship('profession', 'id')
                                ->required()
                                ->reactive()
                                ->extraAttributes(['class' => 'max-w-xs'])
                                ->columnSpan(3)
                                ->options(cache('professions', function () {
                                    $lang = request()->query('lang', 'en');
                                    return \App\Models\Profession::with('translations')->get()->mapWithKeys(function ($p) use ($lang) {
                                        $t = $p->translateFor($lang, 'en');
                                        return [$p->id => $t['name'] ?? ('#'.$p->id)];
                                    })->toArray();
                                }))
                                ->getOptionLabelUsing(function ($value) {
                                    if (!$value) return null;
                                    $lang = request()->query('lang', 'en');
                                    $p = \App\Models\Profession::with('translations')->find($value);
                                    $t = $p?->translateFor($lang, 'en');
                                    return $t['name'] ?? ('#'.$value);
                                })
                                ->afterStateUpdated(function (callable $set) {
                                    $set('training_type_id', null);
                                    $set('case_type_id', null);
                                    $set('specialty_id', null);
                                }),
                                Forms\Components\Select::make('training_type_id')
                                ->label('Training Type')
                                ->options(function (callable $get) {
                                    $professionId = $get('profession_id');
                                    if (!$professionId) return [];
                                     return cache('training_types_' . $professionId, function () use ($professionId) {
                                         $lang = request()->query('lang', 'en');
                                         return \App\Models\TrainingType::with('translations')
                                             ->where('profession_id', $professionId)
                                             ->get()
                                             ->mapWithKeys(function ($tt) use ($lang) {
                                                 $t = $tt->translateFor($lang, 'en');
                                                 return [$tt->id => $t['name'] ?? ('#'.$tt->id)];
                                             })->toArray();
                                     });
                                 })
                                ->required()
                                ->reactive()
                                ->disabled(fn (callable $get) => !$get('profession_id'))
                                ->extraAttributes(['class' => 'max-w-xs'])
                                ->columnSpan(3)
                                ->afterStateUpdated(function (callable $set) {
                                    $set('case_type_id', null);
                                    $set('specialty_id', null);
                                }),
                                Forms\Components\Select::make('case_type_id')
                                ->label('Case Type')
                                ->options(function (callable $get) {
                                    $trainingTypeId = $get('training_type_id');
                                    if (!$trainingTypeId) return [];
                                     return cache('case_types_' . $trainingTypeId, function () use ($trainingTypeId) {
                                         $lang = request()->query('lang', 'en');
                                         return \App\Models\CaseType::with('translations')
                                             ->where('training_type_id', $trainingTypeId)
                                             ->get()
                                             ->mapWithKeys(function ($ct) use ($lang) {
                                                 $t = $ct->translateFor($lang, 'en');
                                                 return [$ct->id => $t['name'] ?? ('#'.$ct->id)];
                                             })->toArray();
                                     });
                                 })
                                ->required()
                                ->reactive()
                                ->disabled(fn (callable $get) => !$get('training_type_id'))
                                ->extraAttributes(['class' => 'max-w-xs'])
                                ->columnSpan(3)
                                ->afterStateUpdated(function (callable $set) {
                                    $set('specialty_id', null);
                                }),
                                Forms\Components\Select::make('specialty_id')
                                ->label('Specialty')
                                ->options(function (callable $get) {
                                    $caseTypeId = $get('case_type_id');
                                    if (!$caseTypeId) return [];
                                     return cache('specialties_' . $caseTypeId, function () use ($caseTypeId) {
                                         $lang = request()->query('lang', 'en');
                                         return \App\Models\Specialty::with('translations')
                                             ->where('case_type_id', $caseTypeId)
                                             ->get()
                                             ->mapWithKeys(function ($s) use ($lang) {
                                                 $t = $s->translateFor($lang, 'en');
                                                 return [$s->id => $t['name'] ?? ('#'.$s->id)];
                                             })->toArray();
                                     });
                                 })
                                ->required()
                                ->reactive()
                                ->disabled(fn (callable $get) => !$get('case_type_id'))
                                ->extraAttributes(['class' => 'max-w-xs'])
                                ->columnSpan(3)
                                ->afterStateUpdated(fn (callable $set) => $set('disease_id', null)),
                                Forms\Components\Select::make('disease_id')
                                    ->label('Disease')
                                    ->options(function (callable $get) {
                                        $specialtyId = $get('specialty_id');
                                        if (!$specialtyId) {
                                            return [];
                                        }
                                        $lang = request()->query('lang', 'en');
                                        return \App\Models\Disease::with('translations')
                                            ->where('enabled', true)
                                            ->where('specialty_id', $specialtyId)
                                            ->get()
                                            ->mapWithKeys(function ($disease) use ($lang) {
                                                $tLang = $disease->translateFor($lang, 'en');
                                                $tEn = $disease->translateFor('en', 'en');
                                                $label = $tLang['name'] ?? $tEn['name'] ?? 'disease';
                                                if (!empty($disease->code)) {
                                                    $label .= ' | ' . $disease->code;
                                                }
                                                if (!empty($disease->main_symptoms)) {
                                                    $label .= ' | ' . (is_array($disease->main_symptoms) ? implode(', ', $disease->main_symptoms) : $disease->main_symptoms);
                                                }
                                                if (!empty($disease->tags)) {
                                                    $label .= ' | ' . (is_array($disease->tags) ? implode(', ', $disease->tags) : $disease->tags);
                                                }
                                                return [$disease->id => $label];
                                            })->toArray();
                                    })
                                            ->searchable()
                                    ->required()
                                            ->reactive()
                                            ->disabled(fn (callable $get) => !$get('specialty_id'))
                                    ->placeholder('Select a disease')
                                    ->helperText('Medical condition or diagnosis for this case')
                                    ->reactive()
                                    ->extraAttributes(['class' => 'max-w-xs'])
                                    ->columnSpan(3)
                                    ->afterStateUpdated(function (callable $set, callable $get) {
                                        $patientAvatarId = $get('../../patient.patient_avatar_id_table');
                                        $diseaseId = $get('disease_id');
                                        $locationId = $get('clinical_scene_id');
                                        $lang = request()->query('lang', 'en');
                                        $location = '';
                                        if ($locationId) {
                                            $scene = \App\Models\ClinicalScene::with('translations')->where('scene_id', $locationId)->first();
                                            if ($scene) {
                                                $t = $scene->translateFor($lang, 'en');
                                                $location = $t['name'] ?? $locationId;
                                            } else {
                                                $location = $locationId;
                                            }
                                        }
                                        $patientName = '';
                                        $patientGender = null;
                                        $patientAge = null;
                                        $patientDescription = null;
                                        if ($patientAvatarId) {
                                            $patient = \App\Models\Patient::where('avatar_id', $patientAvatarId)->first();
                                            if ($patient) {
                                                $patientName = $patient->name ?? '';
                                                $patientGender = $patient->gender ?? null;
                                                $patientAge = $patient->age ?? null;
                                                $patientDescription = $patient->description ?? null;
                                            }
                                        }
                                        $diseaseName = null;
                                        if ($diseaseId) {
                                            $d = \App\Models\Disease::with('translations')->find($diseaseId);
                                            if ($d) {
                                                $t = $d->translateFor($lang, 'en');
                                                $diseaseName = $t['name'] ?? null;
                                            }
                                        }
                                        if ($patientName && $diseaseName) {
                                            $set('patient_prompt', \App\Filament\Resources\CasesResource::generatePatientPrompt(
                                                $patientName,
                                                $diseaseName,
                                                $location,
                                                $patientGender,
                                                $patientAge,
                                                $patientDescription
                                            ));
                                            $description = $get('../../texts.description') ?? $get('description');
                                            $autoFlag = $get('../../texts.description_autogenerated') ?? $get('description_autogenerated');
                                            if (empty($description) || $description === 'Describe the case scenario, patient presentation, and key details...' || $autoFlag) {
                                                $descText = \App\Filament\Resources\CasesResource::generateCaseDescription($patientName, $diseaseName, $location);
                                                $set('description', $descText);
                                                $set('description_autogenerated', true);
                                            }
                                        } else {
                                            $set('patient_prompt', 'Select patient and disease to generate the prompt.');
                                        }
                                    })
                                    ->columnSpanFull(),
                                Forms\Components\Select::make('clinical_scene_id')
                                    ->label('Clinical Scene')
                                    ->options(cache('clinical_scenes', function () {
                                        $lang = request()->query('lang', 'en');
                                        return \App\Models\ClinicalScene::with('translations')
                                            ->where('enabled', true)
                                            ->get()
                                            ->mapWithKeys(function ($cs) use ($lang) {
                                                $t = $cs->translateFor($lang, 'en');
                                                return [$cs->scene_id => $t['name'] ?? $cs->scene_id];
                                            })->toArray();
                                    }))
                                    ->helperText('Select the clinical scene/environment for this case (e.g., Emergency Room, Clinic, Home, etc.)')
                                    ->searchable()
                                    ->required()
                                    ->reactive()
                                    ->extraAttributes(['class' => 'max-w-xs'])
                                    ->columnSpan(3)
                                    ->afterStateUpdated(function (callable $set, callable $get) {
                                        $patientAvatarId = $get('../../patient.patient_avatar_id_table');
                                        $diseaseId = $get('disease_id');
                                        $locationId = $get('clinical_scene_id');
                                        $lang = request()->query('lang', 'en');
                                        $location = '';
                                        if ($locationId) {
                                            $scene = \App\Models\ClinicalScene::with('translations')->where('scene_id', $locationId)->first();
                                            if ($scene) {
                                                $t = $scene->translateFor($lang, 'en');
                                                $location = $t['name'] ?? $locationId;
                                            } else {
                                                $location = $locationId;
                                            }
                                        }
                                        $patientName = '';
                                        if ($patientAvatarId) {
                                            $patient = \App\Models\Patient::where('avatar_id', $patientAvatarId)->first();
                                            $patientName = $patient ? $patient->name : '';
                                        }
                                        $diseaseName = null;
                                        if ($diseaseId) {
                                            $d = \App\Models\Disease::with('translations')->find($diseaseId);
                                            if ($d) {
                                                $t = $d->translateFor($lang, 'en');
                                                $diseaseName = $t['name'] ?? null;
                                            }
                                        }
                                        if ($patientName && $diseaseName) {
                                            $set('patient_prompt', \App\Filament\Resources\CasesResource::generatePatientPrompt($patientName, $diseaseName, $location));
                                            $description = $get('../../texts.description') ?? $get('description');
                                            if (empty($description) || $description === 'Describe the case scenario, patient presentation, and key details...') {
                                                $descText = \App\Filament\Resources\CasesResource::generateCaseDescription($patientName, $diseaseName, $location);
                                                $set('description', $descText);
                                            }
                                        } else {
                                            $set('patient_prompt', 'Select patient and disease to generate the prompt.');
                                        }
                                    })
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('title_practice')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter practice title')
                                    ->helperText('This will be the main title for the case')
                                    ->extraAttributes(['class' => 'max-w-xs'])
                                    ->columnSpan(6),
                                Forms\Components\Hidden::make('supports_guided')->default(true),
                                // Hidden field to persist the stored icon path across wizard steps
                                Forms\Components\Hidden::make('icon_path'),
                                Forms\Components\FileUpload::make('icon')
                                        ->label('Icon')
                                    // Validate via mimes to avoid GD JPEG dependency
                                    ->acceptedFileTypes(['image/*'])
                                    ->rules(['mimes:jpeg,jpg,png,webp', 'max:51200'])
                                    ->image()
                                    ->multiple(false)
                                    // Do not dehydrate the FileUpload state itself, rely on icon_path
                                    ->dehydrated(false)
                                    // Immediately store to B2 on state update and persist the path in icon_path
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        // Single TemporaryUploadedFile
                                        if ($state instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                                            $ext = $state->getClientOriginalExtension();
                                            $filename = \Illuminate\Support\Str::uuid()->toString() . ($ext ? ".{$ext}" : '');
                                                $disk = 'public';
                                                $path = $state->storeAs('cases/icons', $filename, $disk);
                                            $set('icon_path', $path);
                                            return;
                                        }
                                        // Multiple mode sometimes passes an array (even if restricted to 1)
                                        if (is_array($state)) {
                                            $file = $state[0] ?? null;
                                            if ($file instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                                                $ext = $file->getClientOriginalExtension();
                                                $filename = \Illuminate\Support\Str::uuid()->toString() . ($ext ? ".{$ext}" : '');
                                                $disk = 'public';
                                                $path = $file->storeAs('cases/icons', $filename, $disk);
                                                $set('icon_path', $path);
                                            } elseif (is_string($file) && $file !== '') {
                                                // Already a stored path
                                                $set('icon_path', $file);
                                            }
                                            return;
                                        }
                                        // If state is already a string path
                                        if (is_string($state) && $state !== '') {
                                            $set('icon_path', $state);
                                        }
                                    })
                                        ->disk('public')
                                    ->helperText('Upload PNG/JPG/WebP up to 50MB.')
                                    ->columnSpan(3),
                                Forms\Components\Toggle::make('enabled')->label('Enabled')->default(true)->columnSpan(4),
                            ]),
                        Forms\Components\Wizard\Step::make('Patient')
                            ->icon('heroicon-o-table-cells')
                            ->schema([
                                \App\Filament\Components\PatientTablePicker::make('patient_avatar_id_table')
                                    ->label('Choose the patient from the table below')
                                    ->helperText('You can search, filter, and select a patient visually. The selected patient will be used for the case.')
                                    ->columnSpanFull()
                                    ->afterStateUpdated(function (callable $set, callable $get) {
                                        $patientAvatarId = $get('patient_avatar_id_table');
                                        $diseaseId = $get('../general_info.disease_id') ?? $get('disease_id');
                                        $locationId = $get('../general_info.clinical_scene_id') ?? $get('clinical_scene_id');
                                        $lang = request()->query('lang', 'en');
                                        $location = '';
                                        if ($locationId) {
                                            $scene = \App\Models\ClinicalScene::with('translations')->where('scene_id', $locationId)->first();
                                            if ($scene) {
                                                $t = $scene->translateFor($lang, 'en');
                                                $location = $t['name'] ?? $locationId;
                                            } else {
                                                $location = $locationId;
                                            }
                                        }
                                        $patientName = '';
                                        $patientGender = null;
                                        $patientAge = null;
                                        $patientDescription = null;
                                        if ($patientAvatarId) {
                                            $patient = \App\Models\Patient::where('avatar_id', $patientAvatarId)->first();
                                            if ($patient) {
                                                $patientName = $patient->name ?? '';
                                                $patientGender = $patient->gender ?? null;
                                                $patientAge = $patient->age ?? null;
                                                $patientDescription = $patient->description ?? null;
                                            }
                                        }
                                        $diseaseName = null;
                                        if ($diseaseId) {
                                            $d = \App\Models\Disease::with('translations')->find($diseaseId);
                                            if ($d) {
                                                $t = $d->translateFor($lang, 'en');
                                                $diseaseName = $t['name'] ?? null;
                                            }
                                        }
                                        if ($patientName && $diseaseName) {
                                            $set('patient_prompt', \App\Filament\Resources\CasesResource::generatePatientPrompt(
                                                $patientName,
                                                $diseaseName,
                                                $location,
                                                $patientGender,
                                                $patientAge,
                                                $patientDescription
                                            ));
                                            // Auto-fill description if empty or placeholder
                                            $description = $get('../texts.description') ?? $get('description');
                                            $autoFlag = $get('../texts.description_autogenerated') ?? $get('description_autogenerated');
                                            if (empty($description) || $description === 'Describe the case scenario, patient presentation, and key details...' || $autoFlag) {
                                                $descText = \App\Filament\Resources\CasesResource::generateCaseDescription($patientName, $diseaseName, $location);
                                                $set('description', $descText);
                                                $set('description_autogenerated', true);
                                            }
                                        } else {
                                            $set('patient_prompt', 'Select patient and disease to generate the prompt.');
                                        }
                                    })
,
                            ]),
                        Forms\Components\Wizard\Step::make('Texts')
                            ->schema([
                                Forms\Components\Textarea::make('patient_prompt')
                                    ->label('Patient Prompt (auto-generated)')
                                    ->rows(10)
                                    ->readOnly()
                                    ->helperText('This prompt is generated automatically based on the patient, disease, and location.')
                                    ->dehydrated(true),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->placeholder('Describe the case scenario, patient presentation, and key details...')
                                    ->helperText('Provide a comprehensive description of the case for students')
                                    ->rows(4)
                                    ->dehydrated(true)
                                    ->afterStateHydrated(function ($state) {
                                        \Log::debug('[CaseResource Description Hydrated] description=' . var_export($state, true));
                                    })
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        // If user types/edits a non-empty custom description (not the placeholder), stop auto-regenerating
                                        if (!empty($state) && $state !== 'Describe the case scenario, patient presentation, and key details...') {
                                            $set('description_autogenerated', false);
                                        }
                                    }),
                                  Forms\Components\Hidden::make('description_autogenerated')->default(true),
                             ]),
                        Forms\Components\Wizard\Step::make('Evaluation Criteria')
                            ->schema(function () {
                                $contentCriteria = \App\Models\EvaluationCriterion::where('type', 'content')->get();
                                $communicationCriteria = \App\Models\EvaluationCriterion::where('type', 'communication')->get();

                                $allCriteria = $contentCriteria->concat($communicationCriteria);

                                $hiddenFields = $allCriteria->flatMap(function ($criterion) {
                                    return [
                                        Forms\Components\Hidden::make("evaluation_criteria.{$criterion->id}.selected")
                                            ->default(false),
                                        Forms\Components\Hidden::make("evaluation_criteria.{$criterion->id}.importance")
                                            ->default(1),
                                    ];
                                })->toArray();

                                return array_merge([
                                    Forms\Components\Fieldset::make('Case Evaluation Weights')
                                        ->schema([
                                            Forms\Components\View::make('filament.custom.slider-content-communication')
                                                ->label('Content vs Communication Split')
                                                ->columnSpanFull(),
                                            Forms\Components\Hidden::make('content_weight')->default(50),
                                            Forms\Components\Hidden::make('communication_weight')->default(50),
                                        ]),
                                    Forms\Components\Fieldset::make('Specific Evaluation Criteria')
                                        ->schema(array_merge($hiddenFields, [
                                            Forms\Components\View::make('filament.custom.criteria-manager')
                                                ->columnSpanFull()
                                                ->viewData([
                                                    'contentCriteria' => $contentCriteria,
                                                    'communicationCriteria' => $communicationCriteria,
                                                ])
                                        ]))
                                        ->columns(1),
                                ]);
                            }),
                        Forms\Components\Wizard\Step::make('Settings')
                            ->schema([
                                Forms\Components\Grid::make(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('settings.durationMinutes')
                                            ->label('Duration (minutes)')
                                            ->numeric()
                                            ->required()
                                            ->minValue(1)
                                            ->maxValue(30)
                                            ->placeholder('1-30 minutes')
                                            ->helperText('Total time for the case (1-30 minutes)')
                                            ->suffix('min'),
                                        Forms\Components\TextInput::make('settings.preparationMinutes')
                                            ->label('Preparation (minutes)')
                                            ->numeric()
                                            ->required()
                                            ->minValue(1)
                                            ->maxValue(5)
                                            ->placeholder('1-5 minutes')
                                            ->helperText('Time for preparation before the case starts (1-5 minutes)')
                                            ->suffix('min'),
                                        Forms\Components\TextInput::make('settings.warningMinutes')
                                            ->label('Warning (minutes)')
                                            ->numeric()
                                            ->required()
                                            ->placeholder('Must be less than duration')
                                            ->suffix('min')
                                            ->rules([
                                                'required',
                                                'numeric',
                                                'min:1',
                                                function (callable $get) {
                                                    return function (string $attribute, $value, Closure $fail) use ($get) {
                                                        $duration = $get('settings.durationMinutes');
                                                        if ($duration && $value >= $duration) {
                                                            $fail('The warning time must be less than the duration time.');
                                                        }
                                                    };
                                                },
                                            ])
                                            ->helperText(function (callable $get) {
                                                $duration = $get('settings.durationMinutes');
                                                $warning = $get('settings.warningMinutes');

                                                if ($duration && $warning && $warning >= $duration) {
                                                    return '⚠️ Warning time must be less than duration time (' . $duration . ' minutes)';
                                                }

                                                return 'Warning time before case ends (must be less than duration)';
                                            })
                                            ->live(onBlur: true),
                                    ])
                            ]),
                        ])
                    ])
                    ->columnSpanFull()
                    ->extraAttributes(['class' => 'w-full'])
            ]);
    }

    public static function table(Table $table): Table
{
    return $table
        ->recordUrl(fn($record) => route('filament.admin.resources.cases.view', $record))
        ->deferLoading()
        ->columns([
                Tables\Columns\ImageColumn::make('icon_thumb')
                    ->label('Icon')
                    ->getStateUsing(function ($record) {
                        $path = $record->icon ?? null;
                        if (!$path) return null;
                        // Use local public disk for icons
                        $disk = config('filesystems.default', 'public');
                        $cacheKey = 'icon_url:'.$disk.':'.sha1($path);
                        $ttl = now()->addHour();
                        return Cache::remember($cacheKey, $ttl, function () use ($path, $disk) {
                            try {
                                $diskConfig = config("filesystems.disks.{$disk}", []);
                                // If disk is an S3-like private disk, return a temporary signed URL
                                if ((($diskConfig['visibility'] ?? 'public') === 'private') && (($diskConfig['driver'] ?? null) === 's3')) {
                                    return Storage::disk($disk)->temporaryUrl($path, now()->addHours(2));
                                }
                                // For local public disk, return a same-origin relative URL to avoid CORS (different ports)
                                if ($disk === 'public') {
                                    return '/storage/' . ltrim($path, '/');
                                }
                                // Fallback to Storage::url for other disks
                                return Storage::disk($disk)->url($path);
                            } catch (\Throwable $e) {
                                try {
                                    return '/storage/' . ltrim($path, '/');
                                } catch (\Throwable $e2) {
                                    return null;
                                }
                            }
                        });
                    })
                    ->circular()
                    ->height(36)
                    ->width(36)
                    ->extraAttributes(['class' => 'ring-1 ring-gray-200']),
                Tables\Columns\TextColumn::make('title_practice_translated')
                    ->label('Practice Title')
                    ->getStateUsing(function ($record) {
                        $lang = request()->query('lang', 'en');
                        // Prefer translated title; fallback to base field
                        $t = $record->translateFor($lang, 'en');
                        return $t['title_practice'] ?? $record->title_practice ?? null;
                    })
                    ->wrap()
                    ->tooltip(fn ($state) => $state)
                    ->searchable(query: function ($query, string $search) {
                        $query->whereHas('translations', function ($q) use ($search) {
                            $q->whereRaw('lower(title_practice::text) LIKE ?', ['%'.mb_strtolower($search).'%']);
                        });
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('profession_label')
                    ->label('Profession')
                    ->getStateUsing(function ($record) {
                        $lang = request()->query('lang', 'en');
                        $prof = $record->relationLoaded('profession') ? $record->profession : \App\Models\Profession::with('translations')->find($record->profession_id);
                        $t = $prof?->translateFor($lang, 'en');
                        return $t['name'] ?? null;
                    }),
                Tables\Columns\IconColumn::make('enabled')->boolean()->label('Enabled'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('enabled'),
                Tables\Filters\SelectFilter::make('profession_id')
                    ->label('Profession')
                    ->options(function () {
                        $lang = request()->query('lang', 'en');
                        return \App\Models\Profession::with('translations')->get()->mapWithKeys(function ($p) use ($lang) {
                            $t = $p->translateFor($lang, 'en');
                            return [$p->id => $t['name'] ?? ('#'.$p->id)];
                        })->toArray();
                    })
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('details')
                    ->label('Details')
                    ->url(fn($record) => route('filament.admin.resources.cases.view', $record))
                    ->icon('heroicon-o-eye'),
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
            'index' => Pages\ListCases::route('/'),
            'create' => Pages\CreateCases::route('/create'),
            'edit' => Pages\EditCases::route('/{record}/edit'),
            'view' => Pages\ViewCase::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $lang = request()->query('lang', 'en');
        $locales = array_values(array_unique([$lang, 'en']));

        return parent::getEloquentQuery()
            ->select([
                'id',
                'profession_id',
                'case_type_id',
                'specialty_id',
                'training_type_id',
                'disease_id',
                'clinical_scene_id',
                'patient_avatar_id',
                'enabled',
                'icon',
                'settings',
            ])
            ->with([
                'translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'case_id', 'locale', 'title_practice', 'title_exam', 'description', 'patient_prompt']);
                },
                'profession.translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'profession_id', 'locale', 'name']);
                },
                'caseType.translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'case_type_id', 'locale', 'name']);
                },
                'specialty.translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'specialty_id', 'locale', 'name']);
                },
                'trainingType.translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'training_type_id', 'locale', 'name']);
                },
                'disease.translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'disease_id', 'locale', 'name', 'description']);
                },
                'evaluationCriteria.translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'evaluation_criterion_id', 'locale', 'name', 'description']);
                },
                'evaluationCriteria' => function ($q) {
                    $q->select(['evaluation_criteria.id']); // ensure relation loads pivot
                },
            ]);
    }
}
