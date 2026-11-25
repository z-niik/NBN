<?php

namespace App\Filament\Resources\UserProgress;

use UnitEnum;
use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\User_progress;
use Laravel\Prompts\Progress;
use App\Enums\NavigationGroup;
use Filament\Resources\Resource;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\UserProgress\Pages\EditUserProgress;
use App\Filament\Resources\UserProgress\Pages\ListUserProgress;
use App\Filament\Resources\UserProgress\Pages\CreateUserProgress;
use App\Filament\Resources\UserProgress\Schemas\UserProgressForm;
use App\Filament\Resources\UserProgress\Tables\UserProgressTable;

class UserProgressResource extends Resource
{
    protected static ?string $model = User_progress::class;

    // protected static string|BackedEnum|null $navigationIcon = Phosphor::ChartBar;

    protected static ?string $navigationLabel   = 'مراحل پیشرفت کاربر';
    protected static ?string $modelLabel        = 'مرحله پیشرفت کاربر';
    protected static ?string $pluralModelLabel  = 'مراحل پیشرفت کاربر';
    protected static ?int $navigationSort       = 1;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Services;

    protected static ?string $recordTitleAttribute = 'User_progress';

    public static function form(Schema $schema): Schema
    {
        return UserProgressForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserProgressTable::configure($table);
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
            'index' => ListUserProgress::route('/'),
            'create' => CreateUserProgress::route('/create'),
            'edit' => EditUserProgress::route('/{record}/edit'),
        ];
    }
}
