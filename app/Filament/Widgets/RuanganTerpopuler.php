<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RuanganTerpopuler extends ChartWidget
{
    protected ?string $heading = '🏆 Ruangan Paling Sering Dipakai';

    protected ?string $description = '5 ruangan dengan booking terbanyak (30 hari terakhir)';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $data = Booking::query()
            ->select('ruangan_id', DB::raw('count(*) as total'))
            ->whereBetween('mulai', [now()->subDays(30), now()])
            ->whereIn('status', ['disetujui', 'digunakan', 'selesai'])
            ->with('ruangan')
            ->groupBy('ruangan_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total Booking',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',   // blue
                        'rgba(16, 185, 129, 0.8)',   // emerald
                        'rgba(245, 158, 11, 0.8)',   // amber
                        'rgba(139, 92, 246, 0.8)',   // violet
                        'rgba(236, 72, 153, 0.8)',   // pink
                    ],
                    'borderColor' => [
                        'rgb(59, 130, 246)',
                        'rgb(16, 185, 129)',
                        'rgb(245, 158, 11)',
                        'rgb(139, 92, 246)',
                        'rgb(236, 72, 153)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $data->map(fn ($item) => $item->ruangan?->nama ?? 'Unknown')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
