<?php

namespace App\Filament\Resources\Ideas\Schemas;

use Filament\Schemas\Schema;
use App\Models\ConsultantProfiles;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Icon;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;

class IdeaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make()
                    ->schema([

                        TextInput::make('user.full_name')
                            ->label(__('fields.user_name'))
                            ->default(function ($record) {
                                if ($record?->user) {
                                    return $record->user->first_name . ' ' . $record->user->last_name;
                                }
                                   $user = auth()->user();
                                    return $user ? $user->first_name . ' ' . $user->last_name : '';
                                })
                            ->hidden()
                            ->disabled(),
                        TextInput::make('title')
                            ->label(__('fields.idea_title'))
                            ->required(),
                        Select::make('consultant_id')
                            ->belowContent([
                                    Icon::make(Heroicon::InformationCircle),
                                __('fields.select_a_counsultant') ,

                                ])
                            ->label(__('fields.select_consultant'))
                            ->relationship('consultant', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->display_name)
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search) {
                                return ConsultantProfiles::query()
                                    ->with('user')
                                    ->whereHas('user', function ($query) use ($search) {
                                        $query->where('first_name', 'like', "%{$search}%")
                                            ->orWhere('last_name', 'like', "%{$search}%");
                                    })
                                    ->orWhere('expertise', 'like', "%{$search}%")
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn ($consultant) => [
                                        $consultant->id => $consultant->display_name,
                                    ])
                                    ->toArray();
                            })
                            ->getOptionLabelUsing(fn ($value) =>
                                ConsultantProfiles::with('user')->find($value)?->display_name
                            )
                            ->preload()
                            ->required()
                            ->loadingMessage('انتخاب مشاور')
                            ->placeholder(__('fields.type_counsultant_name')),
                        MarkdownEditor::make('description')
                            ->label(__('fields.idea_description'))
                            ->required()
                            ->columnSpan('full'),

                        FileUpload::make('attachments')
                            ->label(__('fields.attachments'))
                            ->multiple()
                            ->maxFiles(5)
                            ->directory('idea-attachments')
                            ->disk('public')
                            ->acceptedFileTypes([
                                    'application/pdf',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'application/vnd.ms-excel',
                                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                    'application/vnd.ms-powerpoint',
                                    'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                    'image/png',
                                    'image/jpeg',
                                        'image/jpg',
                                    'application/zip',
                                    'application/octet-stream',
                            ])
                            ->columnSpan('full'),
                ])->columnSpan('full')
                ->columns(2)
                ,
                ]);

    }
}
