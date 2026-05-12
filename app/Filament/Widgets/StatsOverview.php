<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Ruangan;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Booking hari ini
        $bookingHariIni = Booking::whereDate('mulai', today())
            ->whereIn('status', ['disetujui', 'digunakan'])
            ->count();

        // Booking minggu lalu untuk perbandingan
        $bookingMingguLalu = Booking::whereDate('mulai', today()->subWeek())
            ->whereIn('status', ['disetujui', 'digunakan', 'selesai'])
            ->count();

        $persenTrend = $bookingMingguLalu > 0
            ? round((($bookingHariIni - $bookingMingguLalu) / $bookingMingguLalu) * 100)
            : 0;

        // Pending approval
        $pendingApproval = Booking::where('status', 'pending')->count();

        // Ruangan aktif
        $ruanganAktif = Ruangan::where('status', 'aktif')->count();
        $totalRuangan = Ruangan::count();

        // Total user aktif
        $userAktif = User::where('aktif', true)->count();

        return [
            Stat::make('Booking Hari Ini', $bookingHariIni)
                ->description($persenTrend >= 0 ? "+{$persenTrend}% dari minggu lalu" : "{$persenTrend}% dari minggu lalu")
                ->descriptionIcon($persenTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($persenTrend >= 0 ? 'success' : 'danger')
                ->chart($this->chartHariIni()),

            Stat::make('Menunggu Persetujuan', $pendingApproval)
                ->description($pendingApproval > 0 ? 'Perlu segera direview' : 'Semua sudah diproses')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingApproval > 0 ? 'warning' : 'success'),

            Stat::make('Ruangan Aktif', "{$ruanganAktif} / {$totalRuangan}")
                ->description('Ruangan siap dipakai')
                ->descriptionIcon('heroicon-m-home-modern')
                ->color('info'),

            Stat::make('Karyawan Aktif', $userAktif)
                ->description('Total user terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
        ];
    }

    /**
     * Mini chart untuk trend booking 7 hari terakhir
     */
    protected function chartHariIni(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = Booking::whereDate('mulai', today()->subDays($i))
                ->whereIn('status', ['disetujui', 'digunakan', 'selesai'])
                ->count();
        }
        return $data;
    }
}
