<?php

namespace App\Filament\Booking\Resources\Bookings\Schemas;

use App\Models\Booking;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BookingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kode_booking'),
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('ruangan.id')
                    ->label('Ruangan'),
                TextEntry::make('departemen.id')
                    ->label('Departemen')
                    ->placeholder('-'),
                TextEntry::make('judul'),
                TextEntry::make('deskripsi')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('mulai')
                    ->dateTime(),
                TextEntry::make('selesai')
                    ->dateTime(),
                TextEntry::make('jumlah_peserta')
                    ->numeric(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('disetujui_oleh')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('disetujui_pada')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('catatan_admin')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Booking $record): bool => $record->trashed()),
            ]);
    }
}
