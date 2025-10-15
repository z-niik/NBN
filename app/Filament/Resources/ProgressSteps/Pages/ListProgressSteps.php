<?php

namespace App\Filament\Resources\ProgressSteps\Pages;

use App\Filament\Resources\ProgressSteps\ProgressStepResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgressSteps extends ListRecords
{
    protected static string $resource = ProgressStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
