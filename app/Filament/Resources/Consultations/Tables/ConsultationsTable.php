<?php

namespace App\Filament\Resources\Consultations\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\Consultations\ConsultationResource;

class ConsultationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->emptyStateDescription(__( 'fields.no_consultantion_found'))
            ->emptyStateHeading(__('fields.consultantion_not_found'))
            ->emptyStateIcon(Phosphor::ChatTeardropTextDuotone)
            ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.register_consultant'))
                    ->url(fn () => ConsultationResource::getUrl('create'))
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
