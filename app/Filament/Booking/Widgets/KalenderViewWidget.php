<?php

namespace App\Filament\Booking\Widgets;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Model;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;

class KalenderViewWidget extends FullCalendarWidget
{
    public Model|string|null $model = Booking::class;

    public function config(): array
    {
        return [
            'firstDay' => 1,
            'headerToolbar' => [
                'left' => 'prev,next today',
                'center' => 'title',
                'right' => 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
            ],
            'initialView' => 'timeGridWeek',
            'editable' => false,        // ← READ-ONLY
            'selectable' => false,      // ← TIDAK BISA CREATE DARI KALENDER
            'dayMaxEvents' => true,
            'nowIndicator' => true,
            'slotMinTime' => '07:00:00',
            'slotMaxTime' => '20:00:00',
            'slotDuration' => '00:30:00',
            'businessHours' => [
                'daysOfWeek' => [1, 2, 3, 4, 5],
                'startTime' => '08:00',
                'endTime' => '17:00',
            ],
            'locale' => 'id',
            'timeZone' => 'Asia/Jakarta',
            'buttonText' => [
                'today' => 'Hari Ini',
                'month' => 'Bulan',
                'week' => 'Minggu',
                'day' => 'Hari',
                'list' => 'Agenda',
            ],
            'allDayText' => 'Sepanjang Hari',
            'noEventsText' => 'Tidak ada booking',
        ];
    }

    public function fetchEvents(array $fetchInfo): array
    {
        return Booking::query()
            ->whereBetween('mulai', [$fetchInfo['start'], $fetchInfo['end']])
            ->whereIn('status', ['disetujui', 'digunakan', 'pending'])
            ->with(['ruangan', 'user'])
            ->get()
            ->map(function (Booking $booking) {
                $isMine = $booking->user_id === auth()->id();
                $title = $booking->judul . ' • ' . ($booking->ruangan?->nama ?? '');
                if ($isMine) {
                    $title = '⭐ ' . $title;
                }

                return [
                    'id' => $booking->id,
                    'title' => $title,
                    'start' => $booking->mulai,
                    'end' => $booking->selesai,
                    'backgroundColor' => $this->warnaStatus($booking->status->value, $isMine),
                    'borderColor' => $isMine ? '#1e40af' : $this->warnaStatus($booking->status->value, false),
                    'borderWidth' => $isMine ? 3 : 1,
                    'textColor' => '#ffffff',
                ];
            })
            ->all();
    }

    protected function warnaStatus(string $status, bool $isMine = false): string
    {
        if ($isMine) {
            return '#3b82f6'; // blue untuk booking sendiri
        }

        return match ($status) {
            'pending' => '#f59e0b',
            'disetujui' => '#10b981',
            'digunakan' => '#8b5cf6',
            default => '#6b7280',
        };
    }

    /**
     * Disable semua action — full read-only
     */
    protected function headerActions(): array
    {
        return [];
    }

    protected function modalActions(): array
    {
        return [];
    }
}
