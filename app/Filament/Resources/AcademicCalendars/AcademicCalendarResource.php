<?php

namespace App\Filament\Resources\AcademicCalendars;

use App\Filament\Resources\AcademicCalendars\Pages\CreateAcademicCalendar;
use App\Filament\Resources\AcademicCalendars\Pages\EditAcademicCalendar;
use App\Filament\Resources\AcademicCalendars\Pages\ListAcademicCalendars;
use App\Models\AcademicCalendar;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class AcademicCalendarResource extends Resource
{
    protected static ?string $model = AcademicCalendar::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten & Publikasi';

    protected static ?string $navigationLabel = 'Kalender Akademik';

    protected static ?string $modelLabel = 'Kalender Akademik';

    protected static ?string $pluralModelLabel = 'Jadwal Kalender Akademik';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kalender Akademik')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('academic_year')
                                ->label('Tahun Ajaran')
                                ->placeholder('Contoh: 2026/2027')
                                ->required(),
                            Select::make('term')
                                ->label('Semester / Periode')
                                ->options([
                                    'Semester Ganjil' => 'Semester Ganjil',
                                    'Semester Genap' => 'Semester Genap',
                                    'Tahunan' => 'Satu Tahun Penuh',
                                ])
                                ->required(),
                            Select::make('institution_id')
                                ->label('Unit Pendidikan (Opsional)')
                                ->relationship('institution', 'name')
                                ->placeholder('Semua Unit (Yayasan)'),
                        ]),
                        TextInput::make('title')
                            ->label('Judul Kalender')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Keterangan & Rincian Agenda')
                            ->rows(3),
                        Grid::make(2)->schema([
                            DatePicker::make('start_date')
                                ->label('Tanggal Mulai Periode')
                                ->required(),
                            DatePicker::make('end_date')
                                ->label('Tanggal Selesai Periode')
                                ->required()
                                ->after('start_date'),
                        ]),
                        FileUpload::make('file_path')
                            ->label('Berkas Unduhan PDF Kalender')
                            ->directory('calendars')
                            ->acceptedFileTypes(['application/pdf']),
                        Toggle::make('is_active')
                            ->label('Aktifkan Kalender Ini')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academic_year')
                    ->label('Tahun Ajaran')
                    ->badge()
                    ->sortable(),
                TextColumn::make('term')
                    ->label('Semester'),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                TextColumn::make('institution.name')
                    ->label('Unit')
                    ->placeholder('Semua Unit'),
                TextColumn::make('start_date')
                    ->label('Periode Mulai')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Periode Selesai')
                    ->date('d M Y')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
            ])
            ->defaultSort('start_date', 'desc')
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademicCalendars::route('/'),
            'create' => CreateAcademicCalendar::route('/create'),
            'edit' => EditAcademicCalendar::route('/{record}/edit'),
        ];
    }
}
