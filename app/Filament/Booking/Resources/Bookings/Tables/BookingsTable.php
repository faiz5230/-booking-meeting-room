<?php

namespace App\Filament\Booking\Resources\Bookings\Tables;

use App\Enums\StatusBooking;
use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_booking')
                    ->label('Kode')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('judul')
                    ->label('Judul Meeting')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->judul)
                    ->weight('semibold'),
                TextColumn::make('ruangan.nama')
                    ->label('Ruangan')
                    ->badge()
                    ->color('primary')
                    ->icon('heroicon-o-home-modern'),
                TextColumn::make('user.name')
                    ->label('Pemesan')
                    ->searchable()
                    ->description(fn ($record) => $record->departemen?->nama)
                    ->badge(fn ($record) => $record->user_id === auth()->id() ? 'success' : null)
                    ->color(fn ($record) => $record->user_id === auth()->id() ? 'success' : 'gray')
                    ->formatStateUsing(fn ($state, $record) => 
                        $record->user_id === auth()->id() ? "{$state} (Anda)" : $state
                    ),
                TextColumn::make('mulai')
                    ->label('Mulai')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->icon('heroicon-o-calendar'),
                TextColumn::make('durasi')
                    ->label('Durasi')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('jumlah_peserta')
                    ->label('Peserta')
                    ->suffix(' org')
                    ->alignCenter(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(StatusBooking::class)
                    ->multiple(),
                SelectFilter::make('milik_saya')
                    ->label('Filter Pemesan')
                    ->options([
                        'saya' => 'Booking Saya Saja',
                        'departemen' => 'Departemen Saya',
                        'semua' => 'Semua Booking',
                    ])
                    ->default('semua')
                    ->query(function ($query, array $data) {
                        if (($data['value'] ?? null) === 'saya') {
                            return $query->where('user_id', auth()->id());
                        }
                        if (($data['value'] ?? null) === 'departemen') {
                            return $query->where('departemen_id', auth()->user()->departemen_id);
                        }
                        return $query;
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn (Booking $record): bool => 
                        $record->user_id === auth()->id() && 
                        $record->status->value === 'pending'
                    ),
                Action::make('batalkan')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Booking $record): bool => 
                        $record->user_id === auth()->id() && 
                        in_array($record->status->value, ['pending', 'disetujui']) &&
                        $record->mulai->isFuture()
                    )
                    ->schema([
                        Textarea::make('alasan')
                            ->label('Alasan Pembatalan (opsional)')
                            ->rows(2),
                    ])
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Booking?')
                    ->modalDescription('Booking akan ditandai sebagai dibatalkan. Anda perlu booking ulang jika berubah pikiran.')
                    ->action(function (Booking $record, array $data) {
                        $record->update([
                            'status' => 'dibatalkan',
                            'catatan_admin' => 'Dibatalkan oleh pemesan' . 
                                (!empty($data['alasan']) ? ': ' . $data['alasan'] : ''),
                        ]);
                        Notification::make()
                            ->title('Booking dibatalkan')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('mulai', 'desc')
            ->striped();
    }
}
