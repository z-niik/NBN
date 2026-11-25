<?php

namespace App\Filament\Resources\InvestmentApplications\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\InvestmentApplications\InvestmentApplicationResource;

class InvestmentApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
           ->emptyStateDescription(__( 'fields.no_InvestmentApplication_found'))
            ->emptyStateHeading(__('fields.InvestmentApplication_not_found'))
            ->emptyStateIcon(Phosphor::ArrowBendRightUpBold)
            ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.register_InvestmentApplication'))
                    ->url(fn () => InvestmentApplicationResource::getUrl('create'))
                    ->icon(Phosphor::Plus)
                    ->button(),
            ])
            ->columns([
                //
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
