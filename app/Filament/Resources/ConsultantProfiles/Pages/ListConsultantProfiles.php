<?php

namespace App\Filament\Resources\ConsultantProfiles\Pages;

use App\Filament\Resources\ConsultantProfiles\ConsultantProfileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConsultantProfiles extends ListRecords
{
    protected static string $resource = ConsultantProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
