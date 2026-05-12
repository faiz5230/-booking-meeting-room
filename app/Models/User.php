<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'departemen_id',
    'nip',
    'jabatan',
    'telepon',
    'avatar',
    'aktif',
    'approved_by',          // ← TAMBAH
    'approved_at',          // ← TAMBAH
    'rejected_at',          // ← TAMBAH
    'rejection_reason',     // ← TAMBAH
    ];
    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'aktif' => 'boolean',
        'approved_at' => 'datetime',     // ← TAMBAH
        'rejected_at' => 'datetime',     // ← TAMBAH
         ];
    }
    /**
     * Akses ke Filament admin panel.
     */
public function canAccessPanel(\Filament\Panel $panel): bool
{
    // Panel admin: hanya untuk role admin/super_admin (selalu boleh masuk kalau ada role)
    if ($panel->getId() === 'admin') {
        return $this->aktif && $this->hasRole(['super_admin', 'admin']);
    }

    // Panel booking: butuh email_verified_at + aktif (= sudah approved admin)
    if ($panel->getId() === 'booking') {
        return $this->email_verified_at !== null 
            && $this->aktif 
            && $this->approved_at !== null;
    }

    return false;
}
    /**
     * Relasi: User belongs to Departemen
     */
    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }

    /**
     * Relasi: User has many Bookings
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
    /**
    * Cek status user untuk pesan yang lebih informatif.
    */
    public function getStatusAkun(): string
    {
    if ($this->rejected_at) {
        return 'rejected';
    }
    if (!$this->email_verified_at) {
        return 'pending_verification';
    }
    if (!$this->approved_at) {
        return 'pending_approval';
    }
    if (!$this->aktif) {
        return 'inactive';
    }
    return 'active';
    }
}
