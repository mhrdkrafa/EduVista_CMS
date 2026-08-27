<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingEventsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Agenda & Kegiatan Mendatang';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Event::query()->where('is_published', true)->where('starts_at', '>=', now())->orderBy('starts_at')->limit(5)
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Nama Acara')
                    ->limit(40),
                TextColumn::make('institution.name')
                    ->label('Penyelenggara')
                    ->placeholder('Yayasan'),
                TextColumn::make('location')
                    ->label('Lokasi'),
                TextColumn::make('starts_at')
                    ->label('Waktu Mulai')
                    ->dateTime('d M Y, H:i'),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ]);
    }
}
