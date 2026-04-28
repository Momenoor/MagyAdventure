<?php

namespace App\Filament\Resources\Addons\Schemas;

use App\Enums\AddonType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AddonsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                SpatieMediaLibraryFileUpload::make('image')->collection('addons')->image(),
                TextInput::make('name')->required(),
                Textarea::make('description'),
                Select::make('type')->options(AddonType::class)->required(),
                TextInput::make('price_per_unit')->numeric()->prefix('AED')->required(),
                TextInput::make('total_stock')->numeric()->required(),
                Toggle::make('is_active'),
            ]);
    }
}
