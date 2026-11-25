<?php

namespace App\Filament\Resources\Messages;

use UnitEnum;
use BackedEnum;
use App\Models\Messages;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Enums\NavigationGroup;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\Messages\Pages\EditMessage;
use App\Filament\Resources\Messages\Pages\ListMessages;
use App\Filament\Resources\Messages\Pages\CreateMessage;
use App\Filament\Resources\Messages\Schemas\MessageForm;
use App\Filament\Resources\Messages\Tables\MessagesTable;

class MessageResource extends Resource
{
    protected static ?string $model = Messages::class;

    // protected static string|BackedEnum|null $navigationIcon = Phosphor::ChatText;

    protected static ?string $recordTitleAttribute = 'Messages';
    protected static ?string $navigationLabel   = 'پیام ها';
    protected static ?string $modelLabel        = 'پیام';
    protected static ?string $pluralModelLabel  = 'پیام ها';
    protected static ?int $navigationSort       = 1;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Messenger;
    public static function form(Schema $schema): Schema
    {
        return MessageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MessagesTable::configure($table);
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
            'index' => ListMessages::route('/'),
            'create' => CreateMessage::route('/create'),
            'edit' => EditMessage::route('/{record}/edit'),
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
