<?php

namespace App\Filament\Resources\Materials\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\Materials\MaterialResource;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->emptyStateDescription(__( 'fields.no_material_found'))
            ->emptyStateHeading(__('fields.material_not_found'))
            ->emptyStateIcon(Phosphor::Dresser)
            ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.register_material'))
                    ->url(fn () => MaterialResource::getUrl('create'))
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
