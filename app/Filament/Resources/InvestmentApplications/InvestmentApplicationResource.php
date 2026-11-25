<?php

namespace App\Filament\Resources\InvestmentApplications;

use App\Filament\Resources\InvestmentApplications\Pages\CreateInvestmentApplication;
use App\Filament\Resources\InvestmentApplications\Pages\EditInvestmentApplication;
use App\Filament\Resources\InvestmentApplications\Pages\ListInvestmentApplications;
use App\Filament\Resources\InvestmentApplications\Schemas\InvestmentApplicationForm;
use App\Filament\Resources\InvestmentApplications\Tables\InvestmentApplicationsTable;
use App\Models\InvestmentApplication;
use UnitEnum;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Enums\NavigationGroup;


class InvestmentApplicationResource extends Resource
{
    protected static ?string $model = InvestmentApplication::class;

    protected static ?string $navigationLabel   = 'سرمایه گذاری';
    protected static ?string $modelLabel        = 'سرمایه گذاری';
    protected static ?string $pluralModelLabel  = 'سرمایه گذاری ها';
    protected static ?int $navigationSort       = 4;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::InvestmentOpportunities;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'InvestmentApplication';

    public static function form(Schema $schema): Schema
    {
        return InvestmentApplicationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvestmentApplicationsTable::configure($table);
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
            'index' => ListInvestmentApplications::route('/'),
            'create' => CreateInvestmentApplication::route('/create'),
            'edit' => EditInvestmentApplication::route('/{record}/edit'),
        ];
    }
}
