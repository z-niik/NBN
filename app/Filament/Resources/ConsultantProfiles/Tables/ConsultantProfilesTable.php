<?php

namespace App\Filament\Resources\ConsultantProfiles\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Illuminate\Support\HtmlString;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Enums\ConsulatantExpertiseEnum;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use ToneGabes\Filament\Icons\Enums\Phosphor;
use App\Filament\Resources\ConsultantProfiles\ConsultantProfileResource;

class ConsultantProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
          ->emptyStateDescription(__( 'fields.no_consultant_found'))
            ->emptyStateHeading(__('fields.consultant_not_found'))
            ->emptyStateIcon(Phosphor::UserCircleMinus)
             ->emptyStateActions([
                Action::make('create')
                    ->label(__('fields.register_a_consultant'))
                    ->url(fn () => ConsultantProfileResource::getUrl('create'))
                    ->icon(Phosphor::Plus)
                    ->button(),
            ])

             ->columns([
                TextColumn::make('user.full_name')
                    ->label(__('fields.consultant_name'))
                    ->searchable(['user.first_name', 'user.last_name'])
                    ->sortable(),
                TextColumn::make('user.phone')
                    ->label(__('fields.phone'))
                    ->searchable()
                    ->sortable(),
                // TextColumn::make('expertise')
                //     ->label(__('fields.expertise'))
                //     ->searchable()
                //     ->badge()
                //     ->sortable(),

                TextColumn::make('expertise')
                    ->label(__('fields.expertise'))
                    ->separator(',')
                    ->getStateUsing(fn ($record) => $record->expertise ?? [])
                    ->formatStateUsing(function ($state) {
                        $enum = ConsulatantExpertiseEnum::tryFrom($state);
                        return $enum ? $enum->getLabel() : $state;
                    })
                    ->colors(array_reduce(ConsulatantExpertiseEnum::cases(), function ($carry, $enum) {
                        $carry[$enum->getLabel()] = $enum->getColor();
                        return $carry;
                    }, []))
                    ->searchable()
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('fields.created_at'))
                    ->dateTime()
                    ->jalaliDate()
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
