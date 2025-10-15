<?php

namespace App\Filament\Resources\ConsultantProfiles\Pages;

use App\Models\User;
use App\Enums\UserTypeEnum;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\ConsultantProfiles\ConsultantProfileResource;

class CreateConsultantProfile extends CreateRecord
{
    protected static string $resource = ConsultantProfileResource::class;

    protected function mutateFormDataBeforeCreate(array $data):array
    {
        $data['user_id'] = $data['phone'];
        // dd($data);
        $user = User::where('id', $data['phone'])->first();
        if ($user) {
            $user->update([
                'user_type' => UserTypeEnum::CONSULTANT,
            ]);


        }
    return $data;
    }
}
