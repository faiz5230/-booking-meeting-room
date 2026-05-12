<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Enums\StatusBooking;
use App\Models\Booking;
use App\Notifications\BookingDisetujui;
use App\Notifications\BookingDitolak;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;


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
                    ->copyMessage('Kode berhasil dicopy')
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
                    ->description(fn ($record) => $record->departemen?->nama),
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
                SelectFilter::make('ruangan_id')
                    ->label('Ruangan')
                    ->relationship('ruangan', 'nama')
                    ->searchable()
                    ->preload(),
                Filter::make('mulai')
                    ->label('Rentang Tanggal')
                    ->schema([
                        DatePicker::make('dari')->label('Dari'),
                        DatePicker::make('sampai')->label('Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['dari'] ?? null, fn ($q, $date) => $q->whereDate('mulai', '>=', $date))
                            ->when($data['sampai'] ?? null, fn ($q, $date) => $q->whereDate('mulai', '<=', $date));
                    }),
            ])
            ->recordActions([
                Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Booking $record): bool => $record->status->value === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Booking?')
                    ->modalDescription('Booking akan ditandai disetujui dan pemesan akan dinotifikasi.')
                    ->action(function (Booking $record) {
                        $record->update([
                            'status' => 'disetujui',
                            'disetujui_oleh' => auth()->id(),
                            'disetujui_pada' => now(),
                        ]);
                        $record->user->notify(new BookingDisetujui($record));   // ← TAMBAH INI
                        Notification::make()
                            ->title('Booking disetujui')
                            ->success()
                            ->send();
                    }),
                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Booking $record): bool => $record->status->value === 'pending')
                    ->schema([
                        Textarea::make('catatan_admin')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function (Booking $record, array $data) {
                        $record->update([
                            'status' => 'ditolak',
                            'disetujui_oleh' => auth()->id(),
                            'disetujui_pada' => now(),
                            'catatan_admin' => $data['catatan_admin'],
                        ]);
                        $record->user->notify(new BookingDitolak($record));   // ← TAMBAH INI
                        Notification::make()
                            ->title('Booking ditolak')
                            ->warning()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('mulai', 'desc');
    }
}
