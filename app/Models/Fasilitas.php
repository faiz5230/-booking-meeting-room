<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'icon',
        'deskripsi',
    ];

    /**
     * Relasi: Fasilitas belongs to many Ruangan (with pivot)
     */
    public function ruangans(): BelongsToMany
    {
        return $this->belongsToMany(Ruangan::class, 'fasilitas_ruangan')
            ->withPivot('jumlah')
            ->withTimestamps();
    }
}
