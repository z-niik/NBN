<?php

namespace App\Filament\Resources\Consultations;

use UnitEnum;
use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\Consultations;
use App\Enums\NavigationGroup;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\Consultations\Pages\EditConsultation;
use App\Filament\Resources\Consultations\Pages\ListConsultations;
use App\Filament\Resources\Consultations\Pages\CreateConsultation;
use App\Filament\Resources\Consultations\Schemas\ConsultationForm;
use App\Filament\Resources\Consultations\Tables\ConsultationsTable;

class ConsultationResource extends Resource
{
    protected static ?string $model = Consultations::class;

    // protected static string|BackedEnum|null $navigationIcon = Phosphor::ChatTeardropText;

    protected static ?string $recordTitleAttribute = 'Consultations';
    protected static ?string $navigationLabel   = 'مشاوره ها';
    protected static ?string $modelLabel        = 'مشاوره';
    protected static ?string $pluralModelLabel  = 'مشاوره ها';
    protected static ?int $navigationSort       = 4;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Services;

    public static function form(Schema $schema): Schema
    {
        return ConsultationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConsultationsTable::configure($table);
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
            'index' => ListConsultations::route('/'),
            'create' => CreateConsultation::route('/create'),
            'edit' => EditConsultation::route('/{record}/edit'),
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
