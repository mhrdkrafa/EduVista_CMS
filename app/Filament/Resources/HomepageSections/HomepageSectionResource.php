<?php

namespace App\Filament\Resources\HomepageSections;

use App\Filament\Resources\HomepageSections\Pages\EditHomepageSection;
use App\Filament\Resources\HomepageSections\Pages\ListHomepageSections;
use App\Models\HomepageSection;
use App\Services\HomepageSectionRegistry;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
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
        $registeredTypes = collect(HomepageSectionRegistry::getRegisteredTypes())
            ->mapWithKeys(fn ($item, $key) => [$key => $item['name'] . ' (' . $item['description'] . ')'])
            ->toArray();

        return $schema
            ->components([
                Section::make('Informasi Seksi Beranda')
                    ->schema([
                        TextInput::make('key')
                            ->label('Identifier Key')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('title')
                            ->label('Judul Seksi')
                            ->required()
                            ->maxLength(255),
                        Select::make('type')
                            ->label('Tipe Komponen Terdaftar')
                            ->options($registeredTypes)
                            ->required(),
                        Toggle::make('is_enabled')
                            ->label('Aktifkan & Tampilkan di Beranda')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Nomor Urutan Tampilan (1, 2, 3...)')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        KeyValue::make('config')
                            ->label('Parameter Konfigurasi Seksi (JSON)')
                            ->keyLabel('Kunci Parameter')
                            ->valueLabel('Nilai Parameter')
                            ->helperText('Contoh: kicker, title, description, limit, cta_text, cta_url'),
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
                    ->label('Nama Seksi Beranda')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('key')
                    ->label('Identifier Key')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('type')
                    ->label('Tipe Komponen')
                    ->badge()
                    ->color('info'),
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
