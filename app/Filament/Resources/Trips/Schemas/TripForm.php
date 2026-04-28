<?php

namespace App\Filament\Resources\Trips\Schemas;

use App\Enums\TripCategory;
use App\Enums\TripDifficulty;
use App\Enums\TripStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TripForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Group::make()
                            ->schema([
                                Section::make('Basic Info')->schema([
                                    TextInput::make('title')->required()->live(onBlur: true)
                                        ->afterStateUpdated(function ($state, Set $set) {
                                            $set('slug', Str::slug($state));
                                        }),
                                    TextInput::make('slug')->required()->unique(ignoreRecord: true),
                                    Select::make('category')->options(TripCategory::class)->required(),
                                    Select::make('difficulty')->options(TripDifficulty::class)->required(),
                                    Select::make('status')->options(TripStatus::class)->required(),
                                    Toggle::make('is_featured'),
                                ])->columns(2),
                                Section::make('Details')->schema([
                                    RichEditor::make('description')->required()->columnSpanFull(),
                                    RichEditor::make('itinerary')->columnSpanFull(),
                                    TextInput::make('location')->required(),
                                    TextInput::make('map_embed_url')->label('Google Maps Embed URL'),
                                ])->columns(2),
                                Section::make('Schedule & Capacity')->schema([
                                    DatePicker::make('start_date')->required()->native(false),
                                    DatePicker::make('end_date')->required()->native(false)
                                        ->afterOrEqual('start_date'),
                                    TextInput::make('max_capacity')->numeric()->required(),
                                ])->columns(2),
                                Section::make('Pricing Tiers')->schema([
                                    Repeater::make('pricingTiers')
                                        ->relationship('pricingTiers')
                                        ->schema([
                                            TextInput::make('name')
                                                ->placeholder('e.g., Adult, Child (5-12), VIP')
                                                ->required(),
                                            TextInput::make('price')
                                                ->numeric()
                                                ->prefix('AED')
                                                ->required(),
                                            TextInput::make('description')
                                                ->placeholder('Short description if needed'),
                                        ])
                                        ->columns(3),
                                ]),
                                Section::make('Add-Ons')->schema([
                                    Repeater::make('trip_addons')
                                        ->relationship('addons')
                                        ->schema([
                                            Select::make('addon_id')
                                                ->label('Add-On')
                                                ->options(\App\Models\Addon::query()->active()->pluck('name', 'id'))
                                                ->required()
                                                ->searchable(),
                                            TextInput::make('price')
                                                ->numeric()
                                                ->prefix('AED')
                                                ->label('Custom Price')
                                                ->helperText('Leave empty to use default addon price'),
                                            TextInput::make('available_stock')
                                                ->numeric()
                                                ->label('Available Stock')
                                                ->helperText('Leave empty to use global addon stock'),
                                        ])
                                        ->columns(3)
                                        ->itemLabel(fn(array $state): ?string => \App\Models\Addon::find($state['addon_id'] ?? null)?->name ?? 'New Add-On'),
                                ]),
                            ])
                            ->columnSpan(2),

                        Group::make()
                            ->schema([
                                Section::make('Media')->schema([
                                    SpatieMediaLibraryFileUpload::make('featured_image')
                                        ->disk('public')
                                        ->collection('featured_image')->image()->imageEditor(),
                                    SpatieMediaLibraryFileUpload::make('gallery')
                                        ->disk('public')
                                        ->collection('gallery')->multiple()->image()->reorderable(),
                                ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
