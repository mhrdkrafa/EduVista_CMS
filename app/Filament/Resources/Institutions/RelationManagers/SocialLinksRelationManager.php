<?php

namespace App\Filament\Resources\Institutions\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SocialLinksRelationManager extends RelationManager
{
    protected static string $relationship = 'socialLinks';

    protected static ?string $title = 'Tautan Media Sosial Unit';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('platform')
                    ->label('Platform Media Sosial')
                    ->options([
                        'instagram' => 'Instagram',
                        'youtube' => 'YouTube',
                        'facebook' => 'Facebook',
                        'tiktok' => 'TikTok',
                        'twitter' => 'Twitter / X',
                        'linkedin' => 'LinkedIn',
                    ])
                    ->required(),
                TextInput::make('url')
                    ->label('URL Profil / Channel')
                    ->url()
                    ->required()
                    ->maxLength(255),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('platform')
            ->columns([
                TextColumn::make('platform')
                    ->label('Platform')
                    ->badge(),
                TextColumn::make('url')
                    ->label('URL Tautan')
                    ->limit(50),
                TextColumn::make('sort_order')
                    ->label('Urutan'),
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
