<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\Categories\CategoryResource;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
              ->emptyStateDescription(__( 'fields.no_category_found'))
            ->emptyStateHeading(__('fields.category_not_found'))
            ->emptyStateIcon(Phosphor::StackFill)
            ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.add_category'))
                    ->url(fn () => CategoryResource::getUrl('create'))
                    ->icon(Phosphor::Plus)
                    ->button(),
            ])
            ->columns([
                //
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
