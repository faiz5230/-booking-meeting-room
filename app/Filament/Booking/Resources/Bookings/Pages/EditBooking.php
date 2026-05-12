<?php

namespace App\Filament\Booking\Resources\Bookings\Pages;

use App\Filament\Booking\Resources\Bookings\BookingResource;
use App\Models\Ruangan;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditBooking extends EditRecord
{
    protected static string $resource = BookingResource::class;

    protected function beforeSave(): void
    {
        $data = $this->data;
        $ruangan = Ruangan::find($data['ruangan_id']);

        if (!$ruangan->tersediaPada($data['mulai'], $data['selesai'], $this->record->id)) {
            Notification::make()
                ->title('Konflik Booking!')
                ->body('Waktu yang dipilih sudah dipakai booking lain.')
                ->danger()
                ->persistent()
                ->send();

            $this->halt();
        }
    }
}
