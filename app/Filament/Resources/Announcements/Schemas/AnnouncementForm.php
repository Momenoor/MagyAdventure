<?php

namespace App\Filament\Resources\Announcements\Schemas;

use App\Enums\AnnouncementType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Info')->schema([
                    TextInput::make('title')
                        ->required(),
                    RichEditor::make('body')
                        ->required()
                        ->columnSpanFull(),
                ])
                    ->columnSpan(2),
                Section::make('Settings')->schema([
                    Select::make('type')
                        ->options(AnnouncementType::class)
                        ->required(),
                    Toggle::make('is_published')
                    ->live(),
                    DateTimePicker::make('published_at')
                        ->visible(fn($get) => $get('is_published'))
                        ->requiredIf('is_published', true),
                    DateTimePicker::make('expires_at')
                        ->minDate('published_at')
                        ->after('published_at'),
                ]),
            ])->columns(3);
    }
}
