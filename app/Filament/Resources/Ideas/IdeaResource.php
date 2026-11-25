<?php

namespace App\Filament\Resources\Ideas;

use UnitEnum;
use BackedEnum;
use App\Models\Ideas;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Enums\NavigationGroup;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\Ideas\Pages\EditIdea;
use App\Filament\Resources\Ideas\Pages\ListIdeas;
use App\Filament\Resources\Ideas\Pages\CreateIdea;
use App\Filament\Resources\Ideas\Schemas\IdeaForm;
use App\Filament\Resources\Ideas\Tables\IdeasTable;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IdeaResource extends Resource
{
    protected static ?string $model = Ideas::class;

    // protected static string|BackedEnum|null $navigationIcon = Phosphor::Lightbulb;

    protected static ?string $recordTitleAttribute = 'Ideas';
    protected static ?string $navigationLabel   = 'ایده ها';
    protected static ?string $modelLabel        = 'ایده';
    protected static ?string $pluralModelLabel  = 'ایده ها';
    protected static ?int $navigationSort       = 2;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Services;


    public static function form(Schema $schema): Schema
    {
        return IdeaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IdeasTable::configure($table);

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
            'index' => ListIdeas::route('/'),
            'create' => CreateIdea::route('/create'),
            'edit' => EditIdea::route('/{record}/edit'),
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
