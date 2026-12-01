<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penginapan extends Model
{
    protected $table = 'penginapan';

    protected $fillable = ['kota_id', 'nama', 'alamat', 'latitude', 'longitude', 'fasilitas', 'foto'];


    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function kota()
    {
        return $this->belongsTo(Kota::class, 'kota_id');
    }

    public function tipeKamar()
    {
        return $this->hasMany(TipeKamar::class, 'penginapan_id');
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** Harga per malam terendah, untuk ditampilkan di daftar penginapan. */
    public function getHargaMulaiAttribute(): ?int
    {
        return $this->tipeKamar->min('harga_per_malam');
    }
}
