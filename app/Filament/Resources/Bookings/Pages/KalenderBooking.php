<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class KalenderBooking extends Page
{
    use InteractsWithRecord;

    protected static string $resource = BookingResource::class;

    protected string $view = 'filament.resources.bookings.pages.kalender-booking';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }
}
