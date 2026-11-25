<?php

namespace App\Filament\Resources\ProgressSteps;

use UnitEnum;
use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\ProgressSteps;
use App\Enums\NavigationGroup;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProgressSteps\Pages\EditProgressStep;
use App\Filament\Resources\ProgressSteps\Pages\ListProgressSteps;
use App\Filament\Resources\ProgressSteps\Pages\CreateProgressStep;
use App\Filament\Resources\ProgressSteps\Schemas\ProgressStepForm;
use App\Filament\Resources\ProgressSteps\Tables\ProgressStepsTable;

class ProgressStepResource extends Resource
{
    protected static ?string $model = ProgressSteps::class;

    // protected static string|BackedEnum|null $navigationIcon = Phosphor::Steps;

    protected static ?string $recordTitleAttribute = 'ProgressSteps';
    protected static ?string $navigationLabel   = 'مراحل پیشرفت';
    protected static ?string $modelLabel        = 'مرحله پیشرفت';
    protected static ?string $pluralModelLabel  = 'مراحل پیشرفت';
    protected static ?int $navigationSort       = 3;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Setting;


    public static function form(Schema $schema): Schema
    {
        return ProgressStepForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgressStepsTable::configure($table);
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
            'index' => ListProgressSteps::route('/'),
            'create' => CreateProgressStep::route('/create'),
            'edit' => EditProgressStep::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
