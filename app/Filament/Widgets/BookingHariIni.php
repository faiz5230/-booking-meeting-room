<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class BookingHariIni extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = '📅 Jadwal Meeting Hari Ini';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Booking::query()
                    ->whereDate('mulai', today())
                    ->whereIn('status', ['disetujui', 'digunakan'])
                    ->with(['user', 'ruangan', 'departemen'])
                    ->orderBy('mulai', 'asc')
            )
            ->emptyStateHeading('Tidak ada meeting hari ini')
            ->emptyStateDescription('Selamat menikmati hari yang produktif! 🎉')
            ->emptyStateIcon('heroicon-o-calendar-days')
            ->columns([
                TextColumn::make('mulai')
                    ->label('Waktu')
                    ->time('H:i')
                    ->badge()
                    ->color('primary')
                    ->icon('heroicon-o-clock'),
                TextColumn::make('selesai')
                    ->label('s.d.')
                    ->time('H:i')
                    ->color('gray'),
                TextColumn::make('judul')
                    ->label('Judul Meeting')
                    ->weight('semibold')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->judul),
                TextColumn::make('ruangan.nama')
                    ->label('Ruangan')
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-o-home-modern'),
                TextColumn::make('user.name')
                    ->label('Pemesan')
                    ->description(fn ($record) => $record->departemen?->nama),
                TextColumn::make('jumlah_peserta')
                    ->label('Peserta')
                    ->suffix(' org')
                    ->alignCenter(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ])
            ->paginated(false);
    }
}
