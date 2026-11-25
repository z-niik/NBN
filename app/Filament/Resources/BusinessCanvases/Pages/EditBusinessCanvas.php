<?php

namespace App\Filament\Resources\BusinessCanvases\Pages;

use App\Filament\Resources\BusinessCanvases\BusinessCanvasResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditBusinessCanvas extends EditRecord
{
    protected static string $resource = BusinessCanvasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
