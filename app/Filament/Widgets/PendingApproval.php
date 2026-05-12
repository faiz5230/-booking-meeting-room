<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Notifications\BookingDisetujui;
use App\Notifications\BookingDitolak;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class PendingApproval extends BaseWidget
{
    protected static ?int $sort = 5;

    protected static ?string $heading = '🔔 Menunggu Persetujuan Anda';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Booking::query()
                    ->where('status', 'pending')
                    ->with(['user', 'ruangan', 'departemen'])
                    ->orderBy('mulai', 'asc')
            )
            ->emptyStateHeading('Tidak ada booking pending')
            ->emptyStateDescription('Semua booking sudah diproses ✅')
            ->emptyStateIcon('heroicon-o-check-badge')
            ->columns([
                TextColumn::make('kode_booking')
                    ->label('Kode')
                    ->badge()
                    ->color('gray')
                    ->copyable(),
                TextColumn::make('judul')
                    ->label('Judul')
                    ->weight('semibold')
                    ->limit(35)
                    ->tooltip(fn ($record) => $record->judul),
                TextColumn::make('user.name')
                    ->label('Pemesan')
                    ->description(fn ($record) => $record->departemen?->nama),
                TextColumn::make('ruangan.nama')
                    ->label('Ruangan')
                    ->badge()
                    ->color('info'),
                TextColumn::make('mulai')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('jumlah_peserta')
                    ->label('Peserta')
                    ->suffix(' org')
                    ->alignCenter(),
            ])
            ->recordActions([
                Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Booking?')
                    ->action(function (Booking $record) {
                        $record->update([
                            'status' => 'disetujui',
                            'disetujui_oleh' => auth()->id(),
                            'disetujui_pada' => now(),
                        ]);
                        $record->user->notify(new BookingDisetujui($record));
                        Notification::make()
                            ->title('Booking disetujui')
                            ->success()
                            ->send();
                    }),
                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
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
                        $record->user->notify(new BookingDitolak($record));
                        Notification::make()
                            ->title('Booking ditolak')
                            ->warning()
                            ->send();
                    }),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
