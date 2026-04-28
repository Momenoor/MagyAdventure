<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Trip & Guest')->schema([
                    Select::make('trip_id')->relationship('trip', 'title')->searchable()->required(),
                    Select::make('user_id')->relationship('user', 'name')->searchable()->nullable(),
                    TextInput::make('guest_name')->requiredWithout('user_id'),
                    TextInput::make('guest_email')->email()->requiredWithout('user_id'),
                    TextInput::make('guest_phone'),
                ])->columns(2),
                Section::make('Participants')->schema([
                    TextInput::make('adults')->numeric()->minValue(1)->default(1)->required(),
                    TextInput::make('children')->numeric()->minValue(0)->default(0),
                ])->columns(2),
                Section::make('Add-Ons')->schema([
                    Repeater::make('addons')
                        ->schema([
                            Select::make('addon_id')->relationship('addons', 'name')->required(),
                            TextInput::make('quantity')->numeric()->minValue(1)->required(),
                            TextInput::make('unit_price')->numeric()->prefix('AED')->required(),
                        ])->columns(3),
                ]),
                Section::make('Status')->schema([
                    Select::make('status')->options(BookingStatus::class)->required(),
                    Select::make('payment_status')->options(PaymentStatus::class)->required(),
                    TextInput::make('payment_intent_id'),
                    Textarea::make('notes'),
                ])->columns(2),
            ]);
    }
}
