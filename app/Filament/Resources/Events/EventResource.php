<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Models\Event;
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

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten & Publikasi';

    protected static ?string $navigationLabel = 'Agenda & Acara';

    protected static ?string $modelLabel = 'Agenda Acara';

    protected static ?string $pluralModelLabel = 'Daftar Agenda & Acara';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Acara')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('Nama Agenda / Acara')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                            TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->unique(ignoreRecord: true),
                        ]),
                        Grid::make(2)->schema([
                            Select::make('institution_id')
                                ->label('Unit Penyelenggara')
                                ->relationship('institution', 'name')
                                ->placeholder('Yayasan / Terbuka untuk Umum')
                                ->searchable(),
                            TextInput::make('location')
                                ->label('Lokasi / Tempat Acara')
                                ->placeholder('Contoh: Auditorium Kampus Terpadu')
                                ->required(),
                        ]),
                        Grid::make(2)->schema([
                            DateTimePicker::make('starts_at')
                                ->label('Waktu Mulai')
                                ->required(),
                            DateTimePicker::make('ends_at')
                                ->label('Waktu Selesai')
                                ->after('starts_at'),
                        ]),
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap Acara')
                            ->columnSpanFull(),
                        FileUpload::make('featured_image_path')
                            ->label('Poster / Foto Acara')
                            ->image()
                            ->directory('events'),
                        Toggle::make('is_published')
                            ->label('Publikasikan Acara')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image_path')
                    ->label('Poster'),
                TextColumn::make('title')
                    ->label('Nama Acara')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('institution.name')
                    ->label('Penyelenggara')
                    ->placeholder('Yayasan'),
                TextColumn::make('starts_at')
                    ->label('Mulai')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('location')
                    ->label('Lokasi')
                    ->limit(30),
                IconColumn::make('is_published')
                    ->label('Status')
                    ->boolean(),
            ])
            ->defaultSort('starts_at', 'asc')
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
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}
