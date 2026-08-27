<?php

namespace App\Filament\Resources\HomepageSlides;

use App\Filament\Resources\HomepageSlides\Pages\CreateHomepageSlide;
use App\Filament\Resources\HomepageSlides\Pages\EditHomepageSlide;
use App\Filament\Resources\HomepageSlides\Pages\ListHomepageSlides;
use App\Models\HomepageSlide;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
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
use Filament\Tables\Table;

class HomepageSlideResource extends Resource
{
    protected static ?string $model = HomepageSlide::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Tampilan Website';

    protected static ?string $navigationLabel = 'Banner Slider Beranda';

    protected static ?string $modelLabel = 'Slide Banner';

    protected static ?string $pluralModelLabel = 'Slide Banner Beranda';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Slide')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Banner')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('subtitle')
                            ->label('Subjudul / Deskripsi Singkat')
                            ->rows(2),
                        FileUpload::make('image_path')
                            ->label('Gambar Banner')
                            ->image()
                            ->directory('slides')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9'),
                        Grid::make(2)->schema([
                            TextInput::make('button_label')
                                ->label('Label Tombol Aksi')
                                ->placeholder('Contoh: Daftar PMB'),
                            TextInput::make('button_url')
                                ->label('URL Tombol Aksi')
                                ->placeholder('Contoh: /admissions'),
                        ]),
                    ]),

                Section::make('Pengaturan Tayang & Jadwal')
                    ->schema([
                        Grid::make(3)->schema([
                            Toggle::make('is_active')
                                ->label('Aktif')
                                ->default(true),
                            TextInput::make('sort_order')
                                ->label('Urutan')
                                ->numeric()
                                ->default(0),
                        ]),
                        Grid::make(2)->schema([
                            DateTimePicker::make('starts_at')
                                ->label('Mulai Tayang (Opsional)'),
                            DateTimePicker::make('ends_at')
                                ->label('Selesai Tayang (Opsional)'),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Banner'),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('button_label')
                    ->label('Tombol CTA')
                    ->badge(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => ListHomepageSlides::route('/'),
            'create' => CreateHomepageSlide::route('/create'),
            'edit' => EditHomepageSlide::route('/{record}/edit'),
        ];
    }
}
