<?php

namespace App\Filament\Resources\BusinessCanvases;

use App\Filament\Resources\BusinessCanvases\Pages\CreateBusinessCanvas;
use App\Filament\Resources\BusinessCanvases\Pages\EditBusinessCanvas;
use App\Filament\Resources\BusinessCanvases\Pages\ListBusinessCanvases;
use App\Filament\Resources\BusinessCanvases\Schemas\BusinessCanvasForm;
use App\Filament\Resources\BusinessCanvases\Tables\BusinessCanvasesTable;
use App\Models\BusinessCanvases;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use ToneGabes\Filament\Icons\Enums\Phosphor;

class BusinessCanvasResource extends Resource
{
    protected static ?string $model = BusinessCanvases::class;

    protected static string|BackedEnum|null $navigationIcon = Phosphor::NoteBlank;
    protected static ?string $navigationLabel   = 'بوم کسب و کار';
    protected static ?string $modelLabel        = 'بوم کسب و کار';
    protected static ?string $pluralModelLabel  = 'بوم کسب و کار';
    protected static ?int $navigationSort       = 1;

    public static function form(Schema $schema): Schema
    {
        return BusinessCanvasForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BusinessCanvasesTable::configure($table);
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
            'index' => ListBusinessCanvases::route('/'),
            'create' => CreateBusinessCanvas::route('/create'),
            'edit' => EditBusinessCanvas::route('/{record}/edit'),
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
