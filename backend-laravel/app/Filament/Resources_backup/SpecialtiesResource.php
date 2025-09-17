<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SpecialtiesResource\Pages;
use App\Filament\Resources\SpecialtiesResource\RelationManagers;
use App\Models\Specialty;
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

class SpecialtiesResource extends Resource
{
    protected static ?string $model = Specialty::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Taxonomy';
    protected static ?int $navigationSort = 13;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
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
                            ->native(false),
                        Forms\Components\TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(3),
                Forms\Components\Select::make('case_type_id')
                    ->label('Case Type')
                    ->preload()
                    ->searchable()
                    ->options(function () {
                        $lang = request()->query('lang', 'en');
                        return \App\Models\CaseType::with('translations')
                            ->orderBy('id')
                            ->get()
                            ->mapWithKeys(function ($ct) use ($lang) {
                                $t = $ct->translateFor($lang, 'en');
                                return [$ct->id => ($t['name'] ?? ('#'.$ct->id))];
                            });
                    })
                    ->getOptionLabelUsing(function ($value) {
                        if (!$value) return null;
                        $lang = request()->query('lang', 'en');
                        $ct = \App\Models\CaseType::with('translations')->find($value);
                        $t = $ct?->translateFor($lang, 'en');
                        return $t['name'] ?? ('#'.$value);
                    })
                    ->required(),
                Forms\Components\Toggle::make('enabled')->label('Enabled')->default(true),
                Forms\Components\FileUpload::make('icon')
                    ->image()
                    ->label('Icon')
                    ->disk('public')
                    ->directory('specialties/icons')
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
                        $disk = 'b2';
                        $cacheKey = 'icon_url:'.$disk.':'.sha1($path);
                        $ttl = now()->addHour();
                        return Cache::remember($cacheKey, $ttl, function () use ($path) {
                            try {
                                $b2 = config('filesystems.disks.b2', []);
                                if ((($b2['visibility'] ?? 'private') === 'private') && (($b2['driver'] ?? null) === 's3')) {
                                    return Storage::disk('b2')->temporaryUrl($path, now()->addHours(2));
                                }
                                return Storage::disk('b2')->url($path);
                            } catch (\Throwable $e) {
                                try {
                                    return Storage::url($path);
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
                    ->searchable()
                    ->getStateUsing(function ($record) {
                        $lang = request()->query('lang', 'en');
                        $t = $record->translateFor($lang, 'en');
                        return $t['name'] ?? null;
                    }),
                Tables\Columns\TextColumn::make('case_type_id')
                    ->label('Case Type')
                    ->getStateUsing(function ($record) {
                        $ct = $record->relationLoaded('caseType') ? $record->caseType : \App\Models\CaseType::with('translations')->find($record->case_type_id);
                        $lang = request()->query('lang', 'en');
                        $t = $ct?->translateFor($lang, 'en');
                        return $t['name'] ?? null;
                    }),
                Tables\Columns\IconColumn::make('enabled')->boolean()->label('Enabled'),
                // Temporarily removed icon thumbnail to avoid B2 URL generation during listing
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
            ]);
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
            'index' => Pages\ListSpecialties::route('/'),
            'create' => Pages\CreateSpecialties::route('/create'),
            'edit' => Pages\EditSpecialties::route('/{record}/edit'),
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
            ->select(['id', 'case_type_id', 'enabled', 'icon']);

        if ($isFormPage) {
            // Load all locales on forms so the repeater shows every translation
            $query->with([
                'translations:id,specialty_id,locale,name',
                'caseType.translations:id,case_type_id,locale,name',
            ]);
        } else {
            // Keep listing performant with filtered locales
            $query->with([
                'translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'specialty_id', 'locale', 'name']);
                },
                'caseType.translations' => function ($q) use ($locales) {
                    $q->whereIn('locale', $locales)
                      ->select(['id', 'case_type_id', 'locale', 'name']);
                },
            ]);
        }

        return $query;
    }
}
