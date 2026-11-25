<?php

namespace App\Filament\Resources\BusinessCanvases\Pages;

use App\Filament\Resources\BusinessCanvases\BusinessCanvasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBusinessCanvases extends ListRecords
{
    protected static string $resource = BusinessCanvasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
