<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destinasi extends Model
{
    protected $table = 'destinasi';

    protected $fillable = [
        'kota_id', 'nama', 'kategori', 'deskripsi', 'latitude', 'longitude',
        'harga_tiket', 'jam_buka', 'jam_tutup', 'durasi_kunjungan', 'rating', 'gambar',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'harga_tiket' => 'integer',
        'durasi_kunjungan' => 'integer', // menit
        'rating' => 'float',
    ];

    public function kota()
    {
        return $this->belongsTo(Kota::class, 'kota_id');
    }

    public function perjalanan(): BelongsToMany
    {
        return $this->belongsToMany(Perjalanan::class, 'perjalanan_destinasi')
            ->withPivot('urutan');
    }

    public function itineraryItem(): HasMany
    {
        return $this->hasMany(ItineraryItem::class);
    }

    /* ---------- Scope untuk rekomendasi (F3) ---------- */

    public function scopeDiKota(Builder $query, int $kotaId): Builder
    {
        return $query->where('kota_id', $kotaId);
    }

    public function scopeMaksHarga(Builder $query, ?int $batas): Builder
    {
        return $batas === null ? $query : $query->where('harga_tiket', '<=', $batas);
    }

    public function scopeKategori(Builder $query, array $kategori): Builder
    {
        return $kategori === [] ? $query : $query->whereIn('kategori', $kategori);
    }

    public function scopeUrutRating(Builder $query): Builder
    {
        return $query->orderByDesc('rating')->orderBy('nama');
    }

    /** RNF akurasi: hanya destinasi dengan data lengkap yang boleh direkomendasikan. */
    public function scopeLengkap(Builder $query): Builder
    {
        return $query->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereNotNull('harga_tiket')
            ->whereNotNull('jam_buka')
            ->whereNotNull('jam_tutup')
            ->whereNotNull('durasi_kunjungan');
    }
}
