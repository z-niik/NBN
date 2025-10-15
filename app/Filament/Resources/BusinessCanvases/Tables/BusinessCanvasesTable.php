<?php

namespace App\Filament\Resources\BusinessCanvases\Tables;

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
use App\Filament\Resources\BusinessCanvases\BusinessCanvasResource;

class BusinessCanvasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->emptyStateDescription(__( 'fields.no_canvas_found'))
            ->emptyStateHeading(__('fields.canvas_not_found'))
            ->emptyStateIcon(Phosphor::Notches)
            ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.register_canvas'))
                    ->url(fn () => BusinessCanvasResource::getUrl('create'))
                    ->icon(Phosphor::Plus)
                    ->button(),
            ])
            ->columns([
                TextColumn::make('user.full_name')
                    ->label(__('fields.name')),
                TextColumn::make('user.phone')
                    ->label(__('fields.phone')),
                TextColumn::make('title')
                    ->label(__('fields.canvas_title')),
                TextColumn::make('status')
                    ->label(__('fields.status')),
                TextColumn::make('created_at')
                    ->label(__('fields.created_at'))
                    ->dateTime()
                    ->jalaliDate(),
                TextColumn::make('updated_at')
                    ->label(__('fields.updated_at'))
                    ->dateTime()
                    ->jalaliDate(),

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
