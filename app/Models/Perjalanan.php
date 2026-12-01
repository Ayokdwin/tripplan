<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Perjalanan extends Model
{
    protected $table = 'perjalanan';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_TERSIMPAN = 'tersimpan';

    public const MIN_HARI = 1;
    public const MAKS_HARI = 7;

    protected $fillable = [
        'user_id', 'kota_id', 'judul',
        'tanggal_mulai', 'jumlah_hari',
        'batas_harga_tiket', 'minat', 'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'jumlah_hari' => 'integer',
        'batas_harga_tiket' => 'integer',
        'minat' => 'array',
    ];

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kota(): BelongsTo
    {
        return $this->belongsTo(Kota::class);
    }

    public function destinasi(): BelongsToMany
    {
        return $this->belongsToMany(Destinasi::class, 'perjalanan_destinasi')
            ->withPivot('urutan')
            ->orderBy('perjalanan_destinasi.urutan');
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function itinerary(): HasOne
    {
        return $this->hasOne(Itinerary::class);
    }

    public function getTanggalSelesaiAttribute(): Carbon
    {
        return $this->tanggal_mulai->copy()->addDays($this->jumlah_hari - 1);
    }

    public function milikPengguna(?User $user): bool
    {
        return $user !== null && $this->user_id === $user->id; // AB5
    }

    public function getRentangTanggalAttribute(): string
    {
        $mulai = $this->tanggal_mulai;
        $selesai = $this->tanggal_selesai;

        if ($this->jumlah_hari === 1) {
            return $mulai->translatedFormat('j M Y');
        }

        if ($mulai->year !== $selesai->year) {
            return $mulai->translatedFormat('j M Y') . '–' . $selesai->translatedFormat('j M Y');
        }

        return $mulai->month === $selesai->month
            ? $mulai->translatedFormat('j') . '–' . $selesai->translatedFormat('j M Y')
            : $mulai->translatedFormat('j M') . '–' . $selesai->translatedFormat('j M Y');
    }

    public function menginapPadaHari(int $hariKe): ?Booking
    {
        $tanggal = $this->tanggal_mulai->copy()->addDays($hariKe - 1)->startOfDay();

        return $this->booking->first(
            fn ($b) => $b->status === 'dikonfirmasi'
                && $b->tanggal_masuk->copy()->startOfDay()->lte($tanggal)
                && $b->tanggal_keluar->copy()->startOfDay()->gt($tanggal)
        );
    }
}
