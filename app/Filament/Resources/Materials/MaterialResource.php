<?php

namespace App\Filament\Resources\Materials;

use UnitEnum;
use BackedEnum;
use App\Models\Materials;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Enums\NavigationGroup;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\Materials\Pages\EditMaterial;
use App\Filament\Resources\Materials\Pages\ListMaterials;
use App\Filament\Resources\Materials\Pages\CreateMaterial;
use App\Filament\Resources\Materials\Schemas\MaterialForm;
use App\Filament\Resources\Materials\Tables\MaterialsTable;

class MaterialResource extends Resource
{
    protected static ?string $model = Materials::class;

    // protected static string|BackedEnum|null $navigationIcon = Phosphor::StackSimple;

    protected static ?string $recordTitleAttribute = 'Materials';
    protected static ?string $navigationLabel   = 'عرضه و تقاضا';
    protected static ?string $modelLabel        = 'عرضه و تقاضا';
    protected static ?string $pluralModelLabel  = 'عرضه و تقاضا';
    protected static ?int $navigationSort       = 1;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::SupplyAndDemand;

    public static function form(Schema $schema): Schema
    {
        return MaterialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaterialsTable::configure($table);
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
            'index' => ListMaterials::route('/'),
            'create' => CreateMaterial::route('/create'),
            'edit' => EditMaterial::route('/{record}/edit'),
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
