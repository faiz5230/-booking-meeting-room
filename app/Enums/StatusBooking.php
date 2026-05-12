<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum StatusBooking: string implements HasLabel, HasColor, HasIcon
{
    case Pending = 'pending';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';
    case Digunakan = 'digunakan';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';
    case Expired = 'expired';

    /**
     * Label dalam Bahasa Indonesia
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Persetujuan',
            self::Disetujui => 'Disetujui',
            self::Ditolak => 'Ditolak',
            self::Digunakan => 'Sedang Digunakan',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
            self::Expired => 'Kedaluwarsa',
        };
    }

    /**
     * Warna badge di Filament
     */
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Disetujui => 'success',
            self::Ditolak => 'danger',
            self::Digunakan => 'info',
            self::Selesai => 'gray',
            self::Dibatalkan, self::Expired => 'gray',
        };
    }

    /**
     * Icon Heroicon di Filament
     */
    public function getIcon(): ?string
    {
        return match ($this) {
            self::Pending => 'heroicon-o-clock',
            self::Disetujui => 'heroicon-o-check-circle',
            self::Ditolak => 'heroicon-o-x-circle',
            self::Digunakan => 'heroicon-o-play-circle',
            self::Selesai => 'heroicon-o-check-badge',
            self::Dibatalkan => 'heroicon-o-no-symbol',
            self::Expired => 'heroicon-o-exclamation-triangle',
        };
    }

    /**
     * Helper: list semua status yang dianggap "aktif/blokir slot waktu"
     */
    public static function statusAktif(): array
    {
        return [
            self::Pending->value,
            self::Disetujui->value,
            self::Digunakan->value,
        ];
    }

    /**
     * Helper: list semua status yang dianggap "selesai/tidak relevan"
     */
    public static function statusSelesai(): array
    {
        return [
            self::Selesai->value,
            self::Dibatalkan->value,
            self::Ditolak->value,
            self::Expired->value,
        ];
    }
}
