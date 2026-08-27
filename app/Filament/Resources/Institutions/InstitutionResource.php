<?php

namespace App\Filament\Resources\Institutions;

use App\Filament\Resources\Institutions\Pages\CreateInstitution;
use App\Filament\Resources\Institutions\Pages\EditInstitution;
use App\Filament\Resources\Institutions\Pages\ListInstitutions;
use App\Filament\Resources\Institutions\RelationManagers\SocialLinksRelationManager;
use App\Models\Institution;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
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
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class InstitutionResource extends Resource
{
    protected static ?string $model = Institution::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Kelembagaan & Unit';

    protected static ?string $navigationLabel = 'Unit Pendidikan';

    protected static ?string $modelLabel = 'Unit Pendidikan';

    protected static ?string $pluralModelLabel = 'Daftar Unit Pendidikan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Unit Pendidikan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Sekolah / Unit')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                            TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->unique(ignoreRecord: true),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('code')
                                ->label('Kode Unit (Contoh: SMA-EDV)')
                                ->unique(ignoreRecord: true),
                            Select::make('type')
                                ->label('Jenjang Pendidikan')
                                ->options([
                                    'TK / PAUD' => 'TK / PAUD',
                                    'Sekolah Dasar (SD)' => 'Sekolah Dasar (SD)',
                                    'Sekolah Menengah Pertama (SMP)' => 'Sekolah Menengah Pertama (SMP)',
                                    'Sekolah Menengah Atas (SMA)' => 'Sekolah Menengah Atas (SMA)',
                                    'Sekolah Menengah Kejuruan (SMK)' => 'Sekolah Menengah Kejuruan (SMK)',
                                    'Pusat Pelatihan & Bahasa' => 'Pusat Pelatihan & Bahasa',
                                ])
                                ->required(),
                        ]),
                        Textarea::make('short_description')
                            ->label('Ringkasan / Slogan Singkat')
                            ->rows(2),
                        RichEditor::make('description')
                            ->label('Profil Lengkap & Keunggulan Unit')
                            ->columnSpanFull(),
                    ]),

                Section::make('Media & Kontak')
                    ->schema([
                        Grid::make(2)->schema([
                            FileUpload::make('logo_path')
                                ->label('Logo Unit')
                                ->image()
                                ->directory('institutions/logos'),
                            FileUpload::make('cover_path')
                                ->label('Foto Sampul / Banner')
                                ->image()
                                ->directory('institutions/covers'),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('principal_name')
                                ->label('Nama Kepala Sekolah / Pimpinan'),
                            TextInput::make('phone')
                                ->label('Nomor Telepon'),
                            TextInput::make('email')
                                ->label('Email Unit')
                                ->email(),
                        ]),
                        Textarea::make('address')
                            ->label('Alamat Kampus / Gedung')
                            ->rows(2),
                    ]),

                Section::make('Statistik & Pengaturan Tampil')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('student_count')
                                ->label('Jumlah Siswa / Mahasiswa')
                                ->numeric()
                                ->default(0),
                            TextInput::make('teacher_count')
                                ->label('Jumlah Guru / Dosen')
                                ->numeric()
                                ->default(0),
                            TextInput::make('staff_count')
                                ->label('Jumlah Staf & Karyawan')
                                ->numeric()
                                ->default(0),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('sort_order')
                                ->label('Urutan')
                                ->numeric()
                                ->default(0),
                            Toggle::make('is_active')
                                ->label('Status Aktif')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama Unit')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Institution $record) => $record->code ?? ''),
                TextColumn::make('type')
                    ->label('Jenjang')
                    ->badge(),
                TextColumn::make('principal_name')
                    ->label('Pimpinan / Kepala')
                    ->toggleable(),
                TextColumn::make('student_count')
                    ->label('Siswa')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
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
            SocialLinksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInstitutions::route('/'),
            'create' => CreateInstitution::route('/create'),
            'edit' => EditInstitution::route('/{record}/edit'),
        ];
    }
}
