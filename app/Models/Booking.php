<?php

namespace App\Models;

use App\Enums\StatusBooking;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode_booking',
        'user_id',
        'ruangan_id',
        'departemen_id',
        'judul',
        'deskripsi',
        'mulai',
        'selesai',
        'jumlah_peserta',
        'status',
        'disetujui_oleh',
        'disetujui_pada',
        'catatan_admin',
        'konsumsi',
    ];

    protected $casts = [
        'mulai' => 'datetime',
        'selesai' => 'datetime',
        'disetujui_pada' => 'datetime',
        'konsumsi' => 'array',
        'status' => StatusBooking::class,
    ];

    /**
     * Auto-generate kode booking saat create
     * Format: BMR-20260508-A3X9K
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if (empty($booking->kode_booking)) {
                $booking->kode_booking = 'BMR-' 
                    . now()->format('Ymd') 
                    . '-' 
                    . strtoupper(Str::random(5));
            }
        });
    }

    // ========== RELATIONSHIPS ==========

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    // ========== ACCESSORS ==========

    /**
     * Hitung durasi booking dalam format manusiawi.
     * Contoh: "2 jam 30 menit" atau "45 menit"
     */
    public function getDurasiAttribute(): string
    {
        if (!$this->mulai || !$this->selesai) {
            return '-';
        }

        $totalMenit = $this->mulai->diffInMinutes($this->selesai);
        $jam = floor($totalMenit / 60);
        $menit = $totalMenit % 60;

        if ($jam > 0 && $menit > 0) {
            return "{$jam} jam {$menit} menit";
        }
        if ($jam > 0) {
            return "{$jam} jam";
        }
        return "{$menit} menit";
    }

    /**
     * Format tanggal booking dalam Bahasa Indonesia.
     * Contoh: "Jumat, 8 Mei 2026 - 14:00 s.d. 16:00"
     */
    public function getWaktuFormattedAttribute(): string
    {
        if (!$this->mulai || !$this->selesai) {
            return '-';
        }

        Carbon::setLocale('id');
        $tanggal = $this->mulai->translatedFormat('l, j F Y');
        $jamMulai = $this->mulai->format('H:i');
        $jamSelesai = $this->selesai->format('H:i');

        return "{$tanggal} | {$jamMulai} s.d. {$jamSelesai} WIB";
    }

    // ========== HELPER METHODS ==========

    /**
     * Cek apakah booking masih bisa dibatalkan oleh user.
     * Rule: hanya boleh kalau status pending/disetujui DAN waktu mulai > 1 jam dari sekarang.
     */
    public function dapatDibatalkan(): bool
    {
        if (!in_array($this->status->value, ['pending', 'disetujui'])) {
            return false;
        }
        return $this->mulai->isAfter(now()->addHour());
    }

    /**
     * Cek apakah booking ini bertabrakan dengan booking lain di ruangan yang sama.
     */
    public function adaKonflik(): bool
    {
        return !$this->ruangan->tersediaPada(
            $this->mulai,
            $this->selesai,
            $this->id
        );
    }

    // ========== SCOPES ==========

    /**
     * Scope: hanya booking yang statusnya aktif (memblokir slot)
     */
    public function scopeAktif($query)
    {
        return $query->whereIn('status', StatusBooking::statusAktif());
    }

    /**
     * Scope: booking hari ini
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('mulai', today());
    }

    /**
     * Scope: booking minggu ini
     */
    public function scopeMingguIni($query)
    {
        return $query->whereBetween('mulai', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }
}
