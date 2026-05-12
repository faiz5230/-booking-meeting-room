<?php

namespace App\Filament\Booking\Resources\Bookings\Pages;

use App\Filament\Booking\Resources\Bookings\BookingResource;
use App\Models\Ruangan;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Auto-set user_id, departemen_id, status sebelum save
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['departemen_id'] = auth()->user()->departemen_id;
        $data['status'] = 'pending';
        return $data;
    }

    /**
     * Validasi konflik booking sebelum save
     */
    protected function beforeCreate(): void
    {
        $data = $this->data;
        $ruangan = Ruangan::find($data['ruangan_id']);

        if (!$ruangan->tersediaPada($data['mulai'], $data['selesai'])) {
            Notification::make()
                ->title('Konflik Booking!')
                ->body('Sudah ada booking lain di ruangan ini pada waktu yang Anda pilih. Silakan pilih waktu/ruangan lain.')
                ->danger()
                ->persistent()
                ->send();

            $this->halt();
        }
    }

    protected function getCreatedNotification(): ?\Filament\Notifications\Notification
    {
        return Notification::make()
            ->success()
            ->title('Booking Berhasil Dibuat!')
            ->body('Booking Anda sedang menunggu persetujuan admin. Email konfirmasi akan dikirim segera.');
    }
}
