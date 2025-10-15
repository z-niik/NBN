<?php

namespace App\Filament\Resources\BusinessCanvases\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use App\Enums\CanvasSectionsTypeEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class BusinessCanvasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([

                         TextInput::make('title')
                    ->label(__('fields.canvas_title'))
                    ->required()
                    ->maxLength(255),



                Repeater::make('sections')
                        ->relationship()
                        ->label(__('fields.section_canvas'))
                        ->schema([
                            Select::make('section_type')
                                ->label(__('fields.section_name'))
                                ->options(CanvasSectionsTypeEnum::class)
                                ->required(),

                            Textarea::make('content')
                                    ->label(__('fields.content_section'))
                                    ->rows(4)
                                    ->required(),
                            ])
                            ->minItems(1)
                            ->maxItems(9)
                            ->collapsed()
                            ->itemLabel(function (array $state): string {
                                    $section = $state['section_type'] ?? null;

                                    if (! $section) {
                                        return 'بخش جدید';
                                    }

                                    // اگر مقدار enum باشه
                                    if ($section instanceof CanvasSectionsTypeEnum) {
                                        return "🔹 " . $section->getLabel();
                                    }

                                    // اگر مقدار فقط string باشه (نام enum)
                                    return "🔹 " . CanvasSectionsTypeEnum::from($section)->getLabel();
                                })
                            ->addActionLabel(__('fields.add_section')),

                Textarea::make('description')
                    ->label(__('fields.description'))
                    ->rows(4),
                    ])->columnSpan('full')


            ]);
    }
}
