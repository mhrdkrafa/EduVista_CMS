<?php

namespace App\Filament\Resources\Menus\RelationManagers;

use App\Models\MenuItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'allItems';

    protected static ?string $title = 'Daftar Link & Item Menu';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->label('Label Navigasi')
                    ->required()
                    ->maxLength(255),
                TextInput::make('url')
                    ->label('URL Tujuan')
                    ->placeholder('/contoh-halaman atau https://...')
                    ->maxLength(255),
                Select::make('parent_id')
                    ->label('Induk Menu (Dropdown)')
                    ->options(function ($livewire) {
                        return MenuItem::where('menu_id', $livewire->ownerRecord->id)
                            ->whereNull('parent_id')
                            ->pluck('label', 'id');
                    })
                    ->nullable()
                    ->placeholder('None (Top Level)'),
                Select::make('target')
                    ->label('Target Jendela')
                    ->options([
                        '_self' => 'Buka di Tab Ini (_self)',
                        '_blank' => 'Buka di Tab Baru (_blank)',
                    ])
                    ->default('_self'),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Tampilkan Item')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label')
            ->columns([
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                TextColumn::make('label')
                    ->label('Label')
                    ->searchable()
                    ->formatStateUsing(fn ($record) => $record->parent_id ? '— ' . $record->label : $record->label),
                TextColumn::make('url')
                    ->label('URL Target'),
                TextColumn::make('parent.label')
                    ->label('Menu Induk')
                    ->placeholder('Top Level'),
                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
