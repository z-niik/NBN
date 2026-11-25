<?php

namespace App\Filament\Resources\UserProgress\Schemas;

use App\Models\User;
use Filament\Schemas\Schema;
use App\Enums\UserProgressStatusEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;

class UserProgressForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Select::make('user_id')
                         ->label(__('fields.user'))
                         ->searchable()
                        ->getSearchResultsUsing(fn (string $search): array => User::query()
                                ->where('first_name', 'like', "%{$search}%")
                                ->Orwhere('last_name', 'like', "%{$search}%")
                                ->select('first_name', 'last_name', 'id')
                                ->limit(50)
                                 ->get()
                                ->mapWithKeys(fn ($user) => [
                                        $user->id => "{$user->first_name} {$user->last_name}"
                                    ])
                                ->all())
                            ->options(User::whereNotNull('phone')
                                ->get() // باید get() کنی تا مدل‌ها ساخته بشن
                                ->pluck('full_name', 'id')
                            )
                            ->placeholder(__('fields.enter_user_name')),
                        //   Select::make( 'user_id')
                        //     ->label(__('fields.user'))
                        //     ->relationship('user', 'first_name')
                        //     ->required(),

                        Select::make('progress_step_id')
                            ->label(__('fields.progress_step'))
                            ->relationship('Step', 'title')
                            ->required(),

                        Select::make('status')
                            ->label(__('fields.status'))
                            ->options(UserProgressStatusEnum::class)
                            ->required(),


                        DatePicker::make('started_at')
                            ->label(__('fields.stated_at'))
                            ->default(now())
                            ->jalali(),
                            // ->disabled(),
                            // ->hiddenOn('create'),
                        DateTimePicker::make('completed_at')
                            ->label(__('fields.completed_at'))
                            ->jalali(),
                            // ->disabled(),
                            // ->hiddenOn('create'),

                         Textarea::make('note')
                             ->label(__('fields.note'))
                             ->maxLength(65535)
                             ->rows(3)
                             ->columnSpanFull(),

                    ])->columnSpan('full')
                    ->columns(3)

            ]);
    }
}
