<?php

namespace App\Filament\Booking\Resources\Bookings;

use App\Filament\Booking\Resources\Bookings\Pages\CreateBooking;
use App\Filament\Booking\Resources\Bookings\Pages\EditBooking;
use App\Filament\Booking\Resources\Bookings\Pages\ListBookings;
use App\Filament\Booking\Resources\Bookings\Pages\ViewBooking;
use App\Filament\Booking\Resources\Bookings\Schemas\BookingForm;
use App\Filament\Booking\Resources\Bookings\Schemas\BookingInfolist;
use App\Filament\Booking\Resources\Bookings\Tables\BookingsTable;
use App\Models\Booking;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Semua Booking';

    protected static ?string $modelLabel = 'Booking';

    protected static ?string $pluralModelLabel = 'Booking';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'judul';

    /**
     * User bisa lihat SEMUA booking (transparency).
     * Tapi hanya bisa edit/delete milik sendiri (di-handle di table).
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'ruangan', 'departemen']);
    }

    public static function form(Schema $schema): Schema
    {
        return BookingForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BookingInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'create' => CreateBooking::route('/create'),
            'view' => ViewBooking::route('/{record}'),
            'edit' => EditBooking::route('/{record}/edit'),
        ];
    }
}
