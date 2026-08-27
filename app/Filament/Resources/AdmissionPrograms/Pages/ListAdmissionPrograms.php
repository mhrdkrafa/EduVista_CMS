<?php

namespace App\Filament\Resources\AdmissionPrograms\Pages;

use App\Filament\Resources\AdmissionPrograms\AdmissionProgramResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAdmissionPrograms extends ListRecords
{
    protected static string $resource = AdmissionProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
