<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class TrendBooking extends ChartWidget
{
    protected ?string $heading = '📈 Trend Booking 30 Hari Terakhir';

    protected ?string $description = 'Volume booking harian sebulan terakhir';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        Carbon::setLocale('id');

        $labels = [];
        $data = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $labels[] = $date->translatedFormat('d M');
            $data[] = Booking::whereDate('mulai', $date)
                ->whereIn('status', ['disetujui', 'digunakan', 'selesai'])
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Booking',
                    'data' => $data,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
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
