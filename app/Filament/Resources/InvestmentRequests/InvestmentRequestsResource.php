<?php

namespace App\Filament\Resources\InvestmentRequests;

use App\Filament\Resources\InvestmentRequests\Pages\CreateInvestmentRequests;
use App\Filament\Resources\InvestmentRequests\Pages\EditInvestmentRequests;
use App\Filament\Resources\InvestmentRequests\Pages\ListInvestmentRequests;
use App\Filament\Resources\InvestmentRequests\Schemas\InvestmentRequestsForm;
use App\Filament\Resources\InvestmentRequests\Tables\InvestmentRequestsTable;
use App\Models\InvestmentRequests;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Enums\NavigationGroup;

class InvestmentRequestsResource extends Resource
{
    protected static ?string $model = InvestmentRequests::class;



    protected static ?string $navigationLabel   = 'سرمایه پذیری';
    protected static ?string $modelLabel        = 'سرمایه پذیری';
    protected static ?string $pluralModelLabel  = 'سرمایه پذیری ها';
    protected static ?int $navigationSort       = 4;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::InvestmentOpportunities;

    protected static ?string $recordTitleAttribute = 'InvestmentRequests';

    public static function form(Schema $schema): Schema
    {
        return InvestmentRequestsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvestmentRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInvestmentRequests::route('/'),
            'create' => CreateInvestmentRequests::route('/create'),
            'edit' => EditInvestmentRequests::route('/{record}/edit'),
        ];
    }
}
