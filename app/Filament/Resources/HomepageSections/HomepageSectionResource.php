<?php

namespace App\Filament\Resources\HomepageSections;

use App\Filament\Resources\HomepageSections\Pages\EditHomepageSection;
use App\Filament\Resources\HomepageSections\Pages\ListHomepageSections;
use App\Models\HomepageSection;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HomepageSectionResource extends Resource
{
    protected static ?string $model = HomepageSection::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Tampilan Website';

    protected static ?string $navigationLabel = 'Tata Letak Beranda';

    protected static ?string $modelLabel = 'Seksi Beranda';

    protected static ?string $pluralModelLabel = 'Tata Letak Seksi Beranda';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konfigurasi Bagian Beranda')
                    ->schema([
                        TextInput::make('key')
                            ->label('Key Seksi')
                            ->disabled()
                            ->required(),
                        TextInput::make('title')
                            ->label('Judul Seksi')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('type')
                            ->label('Tipe Komponen')
                            ->disabled(),
                        Toggle::make('is_enabled')
                            ->label('Tampilkan Seksi di Beranda')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->required(),
                        KeyValue::make('config')
                            ->label('Parameter Konfigurasi Tambahan')
                            ->keyLabel('Parameter')
                            ->valueLabel('Nilai'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Nama Bagian / Seksi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('key')
                    ->label('Identifier Key')
                    ->badge(),
                TextColumn::make('type')
                    ->label('Tipe Tampilan'),
                IconColumn::make('is_enabled')
                    ->label('Status Aktif')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHomepageSections::route('/'),
            'edit' => EditHomepageSection::route('/{record}/edit'),
        ];
    }
}
