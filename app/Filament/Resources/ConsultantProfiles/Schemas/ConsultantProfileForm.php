<?php

namespace App\Filament\Resources\ConsultantProfiles\Schemas;

use create;
use App\Models\User;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Icon;
use Filament\Schemas\Components\Group;
use App\Enums\ConsulatantExpertiseEnum;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Fieldset;
use App\Filament\Forms\Components\PlateInput;

class ConsultantProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

             Fieldset::make(__('fields.user_information'))
                ->schema([
                    Section::make()
                        ->schema([

                            // PlateInput::make('plate_number')
                            //     ->label('پلاک خودرو')
                            //     ->required(),
                            Select::make('phone')
                             ->belowContent(Schema::between([
                                    Flex::make([
                                        Icon::make(Heroicon::InformationCircle)
                                            ->grow(false),
                                            __('fields.click_plus_if_no_user_found'),
                                    ]),

                                ]))
                            ->label(__('fields.constultant_name'))
                            ->required()
                            ->searchable()
                            ->getSearchResultsUsing(fn (string $search): array => User::query()
                                ->where('phone', 'like', "%{$search}%")
                                ->select('first_name', 'last_name', 'id')
                                ->limit(50)
                                 ->get()
                                ->mapWithKeys(fn ($user) => [
                                        $user->id => "{$user->first_name} {$user->last_name}"
                                    ])
                                ->all())
                            ->options(User::whereNotNull('phone')->pluck('phone', 'id'))
                            ->placeholder(__('fields.enter_user_phone'))
                            ->createOptionForm([
                                 Section::make()
                                    ->schema([
                                        TextInput::make('user.phone')
                                            ->label(__('fields.phone'))
                                            ->required(),
                                        TextInput::make('user.national_code')
                                            ->label(__('fields.national_code'))
                                            ->required(),
                                        TextInput::make('user.first_name')
                                            ->label(__('fields.first_name'))
                                            ->required(),
                                        TextInput::make('user.last_name')
                                            ->label(__('fields.last_name'))
                                            ->required(),
                                        TextInput::make('user.username')
                                            ->label(__('fields.username'))
                                            ->required(),
                                        TextInput::make('user.password')
                                            ->label(__('fields.password'))
                                            ->password()
                                            ->required(fn ($record) => $record === null),

                            ])->columns(2)
                            ])
                            ->createOptionUsing(function (array $data) {
                                $user=User::create([
                                    'phone' => $data['user']['phone'],
                                    'national_code' => $data['user']['national_code'],
                                    'first_name' => $data['user']['first_name'],
                                    'last_name' => $data['user']['last_name'],
                                    'username' => $data['user']['username'],
                                    'password' => bcrypt($data['user']['last_name']),
                                ]);

                                return $user->id;
                            }),

                            TextInput::make('hours_available')
                                ->label(__('fields.hours_available'))
                                 ->belowContent(Schema::between([
                                    Flex::make([
                                        Icon::make(Heroicon::InformationCircle)
                                            ->grow(false),
                                            __('fields.inser_a_number_for_hours_available'),
                                    ]),

                                ])),
                            TextInput::make('total_clients')
                                ->label(__('fields.total_clients'))
                                 ->belowContent(Schema::between([
                                    Flex::make([
                                        Icon::make(Heroicon::InformationCircle)
                                            ->grow(false),
                                            __('fields.inser_a_number_for_number_of_clients'),
                                    ]),

                                ])),

                            Select::make('expertise')
                                ->label(__('fields.expertise'))
                                ->options(ConsulatantExpertiseEnum::class)
                                ->multiple()
                                ->required(),
                            FileUpload::make('resume')
                                ->label(__('fields.resume'))
                                ->columnSpan('full'),
                        ])->columnSpan('full')
                        ->columns(2)
                ])->columnSpan('full')

                        ]);
        }

}
