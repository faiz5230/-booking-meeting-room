<?php

namespace App\Filament\Booking\Widgets;

use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookingSayaStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $userId = auth()->id();

        $sayaPending = Booking::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        $sayaDisetujui = Booking::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->where('mulai', '>', now())
            ->count();

        $bulanIni = Booking::where('user_id', $userId)
            ->whereMonth('mulai', now()->month)
            ->whereYear('mulai', now()->year)
            ->count();

        $totalSemua = Booking::whereDate('mulai', today())
            ->whereIn('status', ['disetujui', 'digunakan'])
            ->count();

        return [
            Stat::make('Booking Saya Pending', $sayaPending)
                ->description($sayaPending > 0 ? 'Menunggu persetujuan' : 'Tidak ada')
                ->descriptionIcon('heroicon-m-clock')
                ->color($sayaPending > 0 ? 'warning' : 'gray'),

            Stat::make('Booking Saya Mendatang', $sayaDisetujui)
                ->description('Sudah disetujui')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Total Booking Bulan Ini', $bulanIni)
                ->description('Termasuk yang sudah selesai')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),

            Stat::make('Meeting Hari Ini (Semua)', $totalSemua)
                ->description('Di semua ruangan')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
        ];
    }
}
