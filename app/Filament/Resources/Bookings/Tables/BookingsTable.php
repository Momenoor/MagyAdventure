<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_ref')->searchable()->copyable(),
                TextColumn::make('trip.title')->searchable()->limit(30),
                TextColumn::make('guest_name')->searchable(),
                TextColumn::make('guest_email')->searchable(),
                TextColumn::make('total_participants')->formatStateUsing(fn($record) => '(A):' . $record->adults . ' (C):' . $record->children)->label('Pax'),
                TextColumn::make('total_price')->money('AED'),
                TextColumn::make('status')->badge(),
                TextColumn::make('payment_status')->badge(),
                TextColumn::make('booked_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(BookingStatus::class),
                SelectFilter::make('payment_status')->options(PaymentStatus::class),
                SelectFilter::make('trip')->relationship('trip', 'title'),
                Filter::make('booked_at')->schema([
                    TextEntry::make('Booked At'),
                    DatePicker::make('from')->placeholder('From'),
                    DatePicker::make('to')->placeholder('To'),
                ])
                    ->query(fn($query, array $data) => $query->when($data['from'], fn($query) => $query->where('booked_at', '>=', $data['from']))->when($data['to'], fn($query) => $query->where('booked_at', '<=', $data['to']))),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('confirm')
                    ->action(fn($record) => $record->confirm()),
                Action::make('cancel')
                    ->action(fn($record) => $record->cancel()),
                ViewAction::make(),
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
