<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\Users\UserResource;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
          ->emptyStateDescription(__( 'fields.no_user_found'))
            ->emptyStateHeading(__('fields.user_not_found'))
            ->emptyStateIcon(Phosphor::UserCircleMinus)
             ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.register_a_user'))
                    // ->url(static::getUrl('create'))
                    ->url(fn () => UserResource::getUrl('create'))
                    ->icon(Phosphor::Plus)
                    ->button(),
            ])

            ->columns([
                TextColumn::make('first_name')
                    ->label(__('fields.first_name')),
                TextColumn::make('last_name')
                    ->label(__('fields.last_name')),
                TextColumn::make('phone')
                    ->label(__('fields.phone')),
                TextColumn::make('national_code')
                    ->label(__('fields.national_code')),
                TextColumn::make('user_type')
                    ->label(__('fields.user_type')),
                TextColumn::make('status')
                    ->label(__('fields.status')),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
