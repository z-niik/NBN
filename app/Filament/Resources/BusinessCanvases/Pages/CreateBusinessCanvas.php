<?php

namespace App\Filament\Resources\BusinessCanvases\Pages;

use App\Filament\Resources\BusinessCanvases\BusinessCanvasResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBusinessCanvas extends CreateRecord
{
    protected static string $resource = BusinessCanvasResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
        {
            $data['user_id'] = auth()->id();

            return $data;
        }
}
