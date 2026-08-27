<?php

namespace App\Filament\Resources\AdmissionPrograms\Pages;

use App\Filament\Resources\AdmissionPrograms\AdmissionProgramResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditAdmissionProgram extends EditRecord
{
    protected static string $resource = AdmissionProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
