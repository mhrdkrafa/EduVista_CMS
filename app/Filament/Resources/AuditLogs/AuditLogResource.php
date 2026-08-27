<?php

namespace App\Filament\Resources\AuditLogs;

use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Models\AuditLog;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan & Sistem';

    protected static ?string $navigationLabel = 'Log Aktivitas (Audit)';

    protected static ?string $modelLabel = 'Audit Log';

    protected static ?string $pluralModelLabel = 'Catatan Log Aktivitas Sistem';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Rincian Aktivitas')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('user.name')
                                ->label('Pelaku / User')
                                ->disabled(),
                            TextInput::make('action')
                                ->label('Tindakan / Aksi')
                                ->disabled(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('subject_type')
                                ->label('Entitas Objek')
                                ->disabled(),
                            TextInput::make('subject_id')
                                ->label('ID Objek')
                                ->disabled(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('ip_address')
                                ->label('Alamat IP')
                                ->disabled(),
                            TextInput::make('created_at')
                                ->label('Waktu Kejadian')
                                ->disabled(),
                        ]),
                        KeyValue::make('old_values')
                            ->label('Nilai Sebelum (Old Values)')
                            ->disabled(),
                        KeyValue::make('new_values')
                            ->label('Nilai Sesudah (New Values)')
                            ->disabled(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i:s')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Pengguna')
                    ->placeholder('Sistem / Anonymous')
                    ->searchable(),
                TextColumn::make('action')
                    ->label('Aksi')
                    ->badge()
                    ->searchable(),
                TextColumn::make('subject_type')
                    ->label('Entitas')
                    ->formatStateUsing(fn ($state) => class_basename($state)),
                TextColumn::make('ip_address')
                    ->label('Alamat IP'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make(),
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
            'index' => ListAuditLogs::route('/'),
        ];
    }
}
