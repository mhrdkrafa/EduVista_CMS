<?php

namespace App\Filament\Resources\AdmissionPrograms;

use App\Filament\Resources\AdmissionPrograms\Pages\CreateAdmissionProgram;
use App\Filament\Resources\AdmissionPrograms\Pages\EditAdmissionProgram;
use App\Filament\Resources\AdmissionPrograms\Pages\ListAdmissionPrograms;
use App\Filament\Resources\AdmissionPrograms\RelationManagers\FaqsRelationManager;
use App\Filament\Resources\AdmissionPrograms\RelationManagers\FeesRelationManager;
use App\Filament\Resources\AdmissionPrograms\RelationManagers\RequirementsRelationManager;
use App\Filament\Resources\AdmissionPrograms\RelationManagers\StepsRelationManager;
use App\Models\AdmissionProgram;
use App\Models\Document;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AdmissionProgramResource extends Resource
{
    protected static ?string $model = AdmissionProgram::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Penerimaan (PMB)';

    protected static ?string $navigationLabel = 'Program PMB';

    protected static ?string $modelLabel = 'Program PMB';

    protected static ?string $pluralModelLabel = 'Program Penerimaan Siswa Baru';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Program PMB')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('Nama Program PMB')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                            TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->unique(ignoreRecord: true),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('academic_year')
                                ->label('Tahun Ajaran')
                                ->placeholder('Contoh: 2026/2027')
                                ->required(),
                            Select::make('status')
                                ->label('Status Gelombang')
                                ->options([
                                    'draft' => 'Draft / Segera Dibuka',
                                    'open' => 'Pendaftaran Dibuka (Open)',
                                    'closed' => 'Pendaftaran Ditutup (Closed)',
                                ])
                                ->default('open')
                                ->required(),
                        ]),
                        Select::make('institutions')
                            ->label('Unit Pendidikan yang Menerima PMB')
                            ->relationship('institutions', 'name')
                            ->multiple()
                            ->preload()
                            ->required(),
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap & Jalur Seleksi PMB')
                            ->columnSpanFull(),
                    ]),

                Section::make('Jadwal & Tautan Pendaftaran')
                    ->schema([
                        Grid::make(2)->schema([
                            DateTimePicker::make('opens_at')
                                ->label('Jadwal Buka Pendaftaran'),
                            DateTimePicker::make('closes_at')
                                ->label('Jadwal Tutup Pendaftaran')
                                ->after('opens_at'),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('registration_url')
                                ->label('URL Portal Pendaftaran Online')
                                ->placeholder('https://pmb.sekolah.sch.id/daftar')
                                ->url(),
                            Select::make('brochure_document_id')
                                ->label('Brosur PMB Terlampir')
                                ->options(Document::pluck('title', 'id'))
                                ->searchable(),
                        ]),
                        FileUpload::make('hero_image_path')
                            ->label('Banner / Poster PMB')
                            ->image()
                            ->directory('admissions/hero'),
                    ]),

                Section::make('Kontak Panitia & Helpdesk PMB')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('contact_name')
                                ->label('Nama Narahubung / Helpdesk'),
                            TextInput::make('contact_phone')
                                ->label('Nomor WhatsApp PMB'),
                            TextInput::make('contact_email')
                                ->label('Email Layanan PMB')
                                ->email(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Program PMB')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('academic_year')
                    ->label('Tahun Ajaran')
                    ->badge(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'danger' => 'closed',
                        'success' => 'open',
                        'warning' => 'draft',
                    ]),
                TextColumn::make('opens_at')
                    ->label('Buka')
                    ->dateTime('d M Y')
                    ->sortable(),
                TextColumn::make('closes_at')
                    ->label('Tutup')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RequirementsRelationManager::class,
            StepsRelationManager::class,
            FeesRelationManager::class,
            FaqsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdmissionPrograms::route('/'),
            'create' => CreateAdmissionProgram::route('/create'),
            'edit' => EditAdmissionProgram::route('/{record}/edit'),
        ];
    }
}
