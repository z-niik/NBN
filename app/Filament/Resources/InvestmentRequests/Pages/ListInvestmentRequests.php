<?php

namespace App\Filament\Resources\InvestmentRequests\Pages;

use App\Filament\Resources\InvestmentRequests\InvestmentRequestsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInvestmentRequests extends ListRecords
{
    protected static string $resource = InvestmentRequestsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
