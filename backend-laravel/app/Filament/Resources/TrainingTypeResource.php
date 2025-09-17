<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TrainingTypeResource\Pages;
use App\Filament\Resources\TrainingTypeResource\RelationManagers;
use App\Models\TrainingType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use App\Support\Locales;

class TrainingTypeResource extends Resource
{
    protected static ?string $model = TrainingType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Taxonomy';
    protected static ?int $navigationSort = 11;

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
                            ->native(true),
                        Forms\Components\TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(3),
                Forms\Components\Select::make('profession_id')
                    ->label('Profession')
                    ->preload()
                    ->searchable()
                    ->options(function () {
                        $lang = request()->query('lang', 'en');
                        return \App\Models\Profession::with('translations')
                            ->orderBy('id')
                            ->get()
                            ->mapWithKeys(function ($p) use ($lang) {
                                $t = $p->translateFor($lang, 'en');
                                return [$p->id => ($t['name'] ?? ('#'.$p->id))];
                            });
                    })
                    ->getOptionLabelUsing(function ($value) {
                        if (!$value) return null;
                        $lang = request()->query('lang', 'en');
                        $p = \App\Models\Profession::with('translations')->find($value);
                        $t = $p?->translateFor($lang, 'en');
                        return $t['name'] ?? ('#'.$value);
                    })
                    ->required(),
                Forms\Components\Select::make('type')
                    ->options([
                        'practice' => 'Practice',
                        'exam' => 'Exam',
                    ])
                    ->required(),
                Forms\Components\Toggle::make('enabled')->label('Enabled')->default(true),
                Forms\Components\FileUpload::make('icon')
                    ->image()
                    ->label('Icon')
                    ->disk(config('filesystems.default', 'public'))
                    ->directory('training-types/icons')
                    ->visibility('private')
                    ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                        $ext = strtolower($file->getClientOriginalExtension());
                        $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        return Str::slug($base) . '.' . $ext;
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                Tables\Columns\ImageColumn::make('icon_thumb')
                    ->label('Icon')
                    ->getStateUsing(function ($record) {
                        $path = $record->icon ?? null;
                        if (!$path) return null;
                        $disk = config('filesystems.default', 'public');
                        $cacheKey = 'icon_url:'.$disk.':'.sha1($path);
                        $ttl = now()->addHour();
                        return Cache::remember($cacheKey, $ttl, function () use ($path, $disk) {
                            try {
                                $diskConfig = config("filesystems.disks.{$disk}", []);
                                if ((($diskConfig['visibility'] ?? 'public') === 'private') && (($diskConfig['driver'] ?? null) === 's3')) {
                                    return Storage::disk($disk)->temporaryUrl($path, now()->addHours(2));
                                }
                                return Storage::disk($disk)->url($path);
                            } catch (\Throwable $e) {
                                try {
                                    return Storage::disk('public')->url($path);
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
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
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
                Tables\Columns\TextColumn::make('profession_id')
                    ->label('Profession')
                    ->getStateUsing(function ($record) {
                        $p = $record->relationLoaded('profession') ? $record->profession : \App\Models\Profession::with('translations')->find($record->profession_id);
                        $lang = request()->query('lang', 'en');
                        $t = $p?->translateFor($lang, 'en');
                        return $t['name'] ?? null;
                    }),
                Tables\Columns\TextColumn::make('type')->sortable(),
                Tables\Columns\IconColumn::make('enabled')->boolean()->label('Enabled'),
            ])
            ->filters([
                //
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
            'index' => Pages\ListTrainingTypes::route('/'),
            'create' => Pages\CreateTrainingType::route('/create'),
            'edit' => Pages\EditTrainingType::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $lang = request()->query('lang', 'en');
        $locales = array_values(array_unique([$lang, 'en']));

        // Detect if we're on a form page (create/edit). On forms we need ALL translations.
        $routeName = optional(request()->route())->getName();
        $isFormPage = is_string($routeName) && (
            str_contains($routeName, '.create') || str_contains($routeName, '.edit')
        );

        $query = parent::getEloquentQuery()
            ->select(['id', 'profession_id', 'type', 'enabled', 'icon']);

        if ($isFormPage) {
            // Load all translations for the form so the Repeater shows every locale
            $query->with([
                'translations:id,training_type_id,locale,name',
                'profession.translations:id,profession_id,locale,name',
            ]);
        } else {
            // Listing/context with performance-friendly locale filtering
            $query->with([
                'translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'training_type_id', 'locale', 'name']);
                },
                'profession.translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'profession_id', 'locale', 'name']);
                },
            ]);
        }

        return $query;
    }
}
