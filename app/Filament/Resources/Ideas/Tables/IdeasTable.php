<?php

namespace App\Filament\Resources\Ideas\Tables;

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
use App\Filament\Resources\Ideas\IdeaResource;

class IdeasTable
{
    public static function configure(Table $table): Table
    {
        return $table
         ->emptyStateDescription(__( 'fields.no_idea_found'))
            ->emptyStateHeading(__('fields.idea_not_found'))
            ->emptyStateIcon(Phosphor::LightbulbDuotone)
            ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.create_idea'))
                    ->url(fn () => IdeaResource::getUrl('create'))
                    ->icon(Phosphor::Plus)
                    ->button(),
            ])
            ->columns([
                TextColumn::make('user.full_name')
                    ->label(__('fields.user_name'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('title')
                    ->label(__('fields.idea_title'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('consultant.display_name')
                    ->label(__('fields.consultant_name'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('status')
                    ->label(__('fields.status'))
                    ->sortable(),
                TextColumn::make('file_path')
                    ->label('فایل')
                    ->formatStateUsing(fn ($state) => $state ? "<a href='".asset('storage/' . $state)."' target='_blank'>دانلود فایل</a>" : '-')
                    ->html()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('fields.created_at'))
                    ->dateTime('M d, Y')
                    ->sortable()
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
