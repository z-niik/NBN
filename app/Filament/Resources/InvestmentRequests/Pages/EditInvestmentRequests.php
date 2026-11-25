<?php

namespace App\Filament\Resources\InvestmentRequests\Pages;

use App\Filament\Resources\InvestmentRequests\InvestmentRequestsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInvestmentRequests extends EditRecord
{
    protected static string $resource = InvestmentRequestsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
