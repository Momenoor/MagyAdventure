<?php

namespace App\Filament\Resources\Trips\Tables;

use App\Enums\TripCategory;
use App\Enums\TripDifficulty;
use App\Enums\TripStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TripsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('featured_image')->collection('featured_image')->circular(false),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('location')->searchable(),
                TextColumn::make('difficulty')->badge(),
                TextColumn::make('start_date')->date('d M Y')->sortable(),
                TextColumn::make('pricingTiers_min_price')
                    ->label('Price From')
                    ->state(fn ($record) => $record->pricingTiers->min('price'))
                    ->money('AED')
                    ->sortable(),
                TextColumn::make('max_capacity'),
                TextColumn::make('bookings_count')->counts('bookings')->label('Bookings'),
                TextColumn::make('status')->badge(),
                IconColumn::make('is_featured')->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')->options(TripStatus::class),
                SelectFilter::make('category')->options(TripCategory::class),
                SelectFilter::make('difficulty')->options(TripDifficulty::class),
                TernaryFilter::make('is_featured'),
                Filter::make('start_date')->schema([
                    DatePicker::make('start_date_from'),
                    DatePicker::make('start_date_to'),
                ])
                    ->query(fn(Builder $query, array $data) => $query->when(
                        $data['start_date_from'],
                        fn($query) => $query->where('start_date', '>=', $data['start_date_from']),
                    ))
                    ->query(fn(Builder $query, array $data) => $query->when(
                        $data['start_date_to'],
                        fn($query) => $query->where('start_date', '<=', $data['start_date_to']),
                    )),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                Action::make('view_bookings')
                    ->label('View Bookings')
                    ->action(fn($record) => redirect()->route('filament.admin.resources.bookings.index', ['trip' => $record->title]))
                ->icon(Heroicon::OutlinedInformationCircle),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
