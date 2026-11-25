<?php

namespace App\Filament\Resources\ConsultantProfiles\Pages;

use App\Models\User;
use App\Enums\UserTypeEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\ConsultantProfiles\ConsultantProfileResource;

class EditConsultantProfile extends EditRecord
{
    protected static string $resource = ConsultantProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }


}
