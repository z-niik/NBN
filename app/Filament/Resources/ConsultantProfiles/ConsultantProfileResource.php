<?php

namespace App\Filament\Resources\ConsultantProfiles;

use BackedEnum;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use App\Models\ConsultantProfiles;
use Filament\Support\Icons\Heroicon;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\ConsultantProfiles\Pages\EditConsultantProfile;
use App\Filament\Resources\ConsultantProfiles\Pages\ListConsultantProfiles;
use App\Filament\Resources\ConsultantProfiles\Pages\CreateConsultantProfile;
use App\Filament\Resources\ConsultantProfiles\Schemas\ConsultantProfileForm;
use App\Filament\Resources\ConsultantProfiles\Tables\ConsultantProfilesTable;


class ConsultantProfileResource extends Resource
{
    protected static ?string $model = ConsultantProfiles::class;

    protected static string|BackedEnum|null $navigationIcon = Phosphor::UserCircle;

    protected static ?string $recordTitleAttribute = 'ConsultantProfiles';
    protected static ?string $navigationLabel   = 'مشاوران';
    protected static ?string $modelLabel        = 'مشاور';
    protected static ?string $pluralModelLabel  = 'مشاوران';
    protected static ?int $navigationSort       = 1;

    public static function form(Schema $schema): Schema
    {
        return ConsultantProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConsultantProfilesTable::configure($table);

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
            'index' => ListConsultantProfiles::route('/'),
            'create' => CreateConsultantProfile::route('/create'),
            'edit' => EditConsultantProfile::route('/{record}/edit'),
        ];
    }
}
