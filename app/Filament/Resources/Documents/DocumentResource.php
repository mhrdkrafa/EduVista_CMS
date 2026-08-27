<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\Documents\Pages\CreateDocument;
use App\Filament\Resources\Documents\Pages\EditDocument;
use App\Filament\Resources\Documents\Pages\ListDocuments;
use App\Models\Category;
use App\Models\Document;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DateTimePicker;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Media & Dokumen';

    protected static ?string $navigationLabel = 'Repositori Dokumen';

    protected static ?string $modelLabel = 'Dokumen';

    protected static ?string $pluralModelLabel = 'Repositori Dokumen & Berkas';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowDown;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dokumen')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('Nama / Judul Dokumen')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                            TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->unique(ignoreRecord: true),
                        ]),
                        Grid::make(2)->schema([
                            Select::make('category_id')
                                ->label('Kategori Dokumen')
                                ->options(Category::where('type', 'document')->pluck('name', 'id'))
                                ->searchable()
                                ->required(),
                            Select::make('institution_id')
                                ->label('Unit Pendidikan Terkait')
                                ->relationship('institution', 'name')
                                ->placeholder('Umum / Semua Unit'),
                        ]),
                        Textarea::make('description')
                            ->label('Deskripsi & Petunjuk Unduhan')
                            ->rows(3),
                    ]),

                Section::make('Berkas & Pengaturan Unduhan')
                    ->schema([
                        FileUpload::make('file_path')
                            ->label('Unggah Berkas (PDF, DOCX, XLSX, ZIP)')
                            ->directory('documents')
                            ->storeFileNamesIn('file_name')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/zip',
                            ])
                            ->required(),
                        Grid::make(3)->schema([
                            TextInput::make('version')
                                ->label('Versi Berkas')
                                ->default('1.0'),
                            DateTimePicker::make('published_at')
                                ->label('Tanggal Terbit')
                                ->default(now()),
                            Toggle::make('is_public')
                                ->label('Terbuka untuk Publik')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Nama Dokumen')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Document $record) => $record->category?->name ?? 'Dokumen'),
                TextColumn::make('version')
                    ->label('Versi')
                    ->badge(),
                TextColumn::make('formatted_size')
                    ->label('Ukuran'),
                TextColumn::make('download_count')
                    ->label('Unduhan')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_public')
                    ->label('Publik')
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label('Terbit')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->options(Category::where('type', 'document')->pluck('name', 'id')),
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
            'index' => ListDocuments::route('/'),
            'create' => CreateDocument::route('/create'),
            'edit' => EditDocument::route('/{record}/edit'),
        ];
    }
}
