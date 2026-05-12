<?php

namespace App\Filament\Booking\Pages;

use App\Filament\Booking\Widgets\KalenderViewWidget;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class KalenderBooking extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static ?string $navigationLabel = 'Kalender';

    protected static ?string $title = 'Kalender Booking Ruangan';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.booking.pages.kalender-booking';

    protected function getHeaderWidgets(): array
    {
        return [
            KalenderViewWidget::class,
        ];
    }

    public function getColumns(): int|string|array
    {
        return 1;
    }
}
