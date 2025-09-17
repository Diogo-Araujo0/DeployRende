<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PatientResource\Pages;
use App\Filament\Resources\PatientResource\RelationManagers;
use App\Models\Patient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Collection;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    
    protected static ?string $navigationLabel = 'Patients';
    
    protected static ?string $modelLabel = 'Patient';
    
    protected static ?string $pluralModelLabel = 'Patients';
    
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Core';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Patient Information')
                    ->description('Basic information about the patient')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter patient name')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('avatar_id')
                            ->required()
                            ->unique(Patient::class, 'avatar_id', ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('Enter unique avatar ID')
                            ->helperText('This ID will be used to link the patient with cases')
                            ->columnSpanFull(),
                        Forms\Components\Select::make('gender')
                            ->label('Gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                            ])
                            ->required()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('age')
                            ->label('Age')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(120)
                            ->required()
                            ->columnSpan(1),
                    ])
                    ->columns(2),
                    
                Forms\Components\Section::make('Description')
                    ->description('Detailed description of the patient')
                    ->schema([
                        Forms\Components\RichEditor::make('description')
                            ->placeholder('Enter patient description...')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                                'undo',
                                'redo',
                            ])
                            ->columnSpanFull(),
                    ]),
                    
                Forms\Components\Section::make('Status')
                    ->description('Patient availability status')
                    ->schema([
                        Forms\Components\Toggle::make('enabled')
                            ->label('Enabled')
                            ->helperText('Whether this patient is available for use in cases')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium)
                    ->description(fn (Patient $record): string => $record->avatar_id),
                Tables\Columns\TextColumn::make('gender')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state === 'male' ? 'info' : 'pink'),
                Tables\Columns\TextColumn::make('age')
                    ->sortable()
                    ->suffix(' yrs')
                    ->alignCenter(),
                    
                Tables\Columns\TextColumn::make('description_translated')
                    ->label('Description')
                    ->getStateUsing(function (Patient $record) {
                        $lang = request()->query('lang', 'en');
                        $t = $record->translateFor($lang, 'en');
                        return (string)($t['description'] ?? '');
                    })
                    ->limit(100)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = (string) $column->getState();
                        if (strlen(strip_tags($state)) <= 100) {
                            return null;
                        }
                        return $state;
                    })
                    ->html()
                    ->wrap(),
                    
                Tables\Columns\IconColumn::make('enabled')
                    ->boolean()
                    ->label('Status')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                    
                Tables\Columns\TextColumn::make('cases_count')
                    ->label('Cases')
                    ->getStateUsing(fn (Patient $record) => (int)($record->cases_count ?? 0))
                    ->badge()
                    ->color('info'),
                    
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
                Tables\Filters\Filter::make('gender')
                    ->label('Gender')
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data) {
                        if ($data['value'] === 'male') {
                            $query->where('gender', 'male');
                        } elseif ($data['value'] === 'female') {
                            $query->where('gender', 'female');
                        }
                    })
                    ->form([
                        Forms\Components\Select::make('value')
                            ->label('Gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                            ])
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalWidth('5xl'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('enable')
                        ->label('Enable Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (Collection $records) => $records->each->update(['enabled' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('disable')
                        ->label('Disable Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn (Collection $records) => $records->each->update(['enabled' => false]))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\CasesRelationManager::class,
        ];
    }
    
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Patient Information')
                    ->schema([
                        TextEntry::make('name')
                            ->weight(FontWeight::Bold)
                            ->size('lg'),
                        TextEntry::make('avatar_id')
                            ->label('Avatar ID')
                            ->badge()
                            ->color('info'),
                        TextEntry::make('gender')
                            ->badge()
                            ->color(fn ($state) => $state === 'male' ? 'info' : 'pink'),
                        TextEntry::make('age')
                            ->label('Age')
                            ->suffix(' yrs'),
                        TextEntry::make('enabled')
                            ->label('Status')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'danger')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Enabled' : 'Disabled'),
                    ])
                    ->columns(3),
                    
                Section::make('Description')
                    ->schema([
                        TextEntry::make('description_translated')
                            ->label('')
                            ->getStateUsing(function (?Patient $record) {
                                if (!$record) return '';
                                $lang = request()->query('lang', 'en');
                                $t = $record->translateFor($lang, 'en');
                                return (string)($t['description'] ?? '');
                            })
                            ->html()
                            ->prose()
                            ->hiddenLabel(),
                    ])
                    ->collapsible()
                    ->collapsed(function (?Patient $record): bool {
                        if (!$record) return false;
                        $lang = request()->query('lang', 'en');
                        $t = $record->translateFor($lang, 'en');
                        $text = (string)($t['description'] ?? '');
                        return strlen(strip_tags($text)) > 200;
                    }),
                    
                Section::make('Statistics')
                    ->schema([
                        TextEntry::make('cases_count')
                            ->label('Total Cases')
                            ->badge()
                            ->color('info'),
                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime(),
                    ])
                    ->columns(3),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            'create' => Pages\CreatePatient::route('/create'),
            'view' => Pages\ViewPatient::route('/{record}'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }

    /**
     * Garante que o cases_count seja carregado corretamente usando withCount('cases')
     */
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->withCount('cases');
    }
}
