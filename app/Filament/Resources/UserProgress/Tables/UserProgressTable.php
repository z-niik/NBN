<?php

namespace App\Filament\Resources\UserProgress\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use App\Enums\UserProgressStatusEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\UserProgress\UserProgressResource;

class UserProgressTable
{
    public static function configure(Table $table): Table
    {
       return $table
              ->emptyStateDescription(__( 'fields.no_user_progress_found'))
            ->emptyStateHeading(__('fields.user_progress_not_found'))
            ->emptyStateIcon(Phosphor::ChartBar)
            ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.register_user_progress'))
                    ->url(fn () => UserProgressResource::getUrl('create'))
                    ->icon(Phosphor::Plus)
                    ->button(),
            ])
            ->columns([
                TextColumn::make('user.full_name')
                    ->label(__('fields.user'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('Step.title')
                    ->label(__('fields.progress_step'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('fields.status'))
                    // ->enum(UserProgressStatusEnum::getLabels())
                    ->sortable(),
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
