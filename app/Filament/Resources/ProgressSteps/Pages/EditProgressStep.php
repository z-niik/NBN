<?php

namespace App\Filament\Resources\ProgressSteps\Pages;

use App\Filament\Resources\ProgressSteps\ProgressStepResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditProgressStep extends EditRecord
{
    protected static string $resource = ProgressStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
