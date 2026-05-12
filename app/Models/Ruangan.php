<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $fillable = [
        'nama',
        'kode',
        'lokasi',
        'kapasitas',
        'deskripsi',
        'foto',
        'status',
    ];

    /**
     * Relasi: Ruangan belongs to many Fasilitas (with pivot)
     */
    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(Fasilitas::class, 'fasilitas_ruangan')
            ->withPivot('jumlah')
            ->withTimestamps();
    }

    /**
     * Relasi: Ruangan has many Bookings
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Cek apakah ruangan tersedia di rentang waktu tertentu.
     * Berguna untuk validasi konflik saat user mau booking.
     */
    public function tersediaPada($mulai, $selesai, $excludeBookingId = null): bool
    {
        $query = $this->bookings()
            ->whereIn('status', ['pending', 'disetujui', 'digunakan'])
            ->where(function ($q) use ($mulai, $selesai) {
                // Logic: dua range waktu bertabrakan kalau:
                // mulai_baru < selesai_lama DAN selesai_baru > mulai_lama
                $q->where('mulai', '<', $selesai)
                  ->where('selesai', '>', $mulai);
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->doesntExist();
    }

    /**
     * Cari ruangan tersedia berdasarkan tanggal/jam & kapasitas minimum.
     * Static method - bisa dipanggil dengan Ruangan::cariTersedia(...)
     */
    public static function cariTersedia($mulai, $selesai, $kapasitasMin = 1)
    {
        return static::where('status', 'aktif')
            ->where('kapasitas', '>=', $kapasitasMin)
            ->whereDoesntHave('bookings', function ($query) use ($mulai, $selesai) {
                $query->whereIn('status', ['pending', 'disetujui', 'digunakan'])
                    ->where('mulai', '<', $selesai)
                    ->where('selesai', '>', $mulai);
            })
            ->get();
    }
}
