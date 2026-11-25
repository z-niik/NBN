<?php

namespace App\Filament\Resources\ProgressSteps\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\ProgressSteps\ProgressStepResource;

class ProgressStepsTable
{
    public static function configure(Table $table): Table
    {
        return $table
              ->emptyStateDescription(__( 'fields.no_progress_step_found'))
            ->emptyStateHeading(__('fields.progress_step_not_found'))
            ->emptyStateIcon(Phosphor::Steps)
            ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.register_progress_step'))
                    ->url(fn () => ProgressStepResource::getUrl('create'))
                    ->icon(Phosphor::Plus)
                    ->button(),
            ])
            ->columns([
               TextColumn::make('title')
                    ->label(__('fields.title'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('order_index')
                    ->label(__('fields.order'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label(__('fields.description'))
                    ->limit(50)
                    ->wrap()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('fields.created_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('fields.updated_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('fields.deleted_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
