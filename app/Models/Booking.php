<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Booking extends Model
{
    protected $table = 'booking';

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIKONFIRMASI,
        self::STATUS_DITOLAK,
        self::STATUS_DIBATALKAN,
    ];

    protected $fillable = [
        'user_id', 'perjalanan_id', 'penginapan_id', 'tipe_kamar_id',
        'tanggal_masuk', 'tanggal_keluar', 'jumlah_tamu',
        'estimasi_biaya', 'status', 'diperbarui_pada',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
        'jumlah_tamu' => 'integer',
        'estimasi_biaya' => 'integer',
        'diperbarui_pada' => 'datetime',
    ];

    protected $attributes = [
        'status' => self::STATUS_MENUNGGU,
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function perjalanan(): BelongsTo
    {
        return $this->belongsTo(Perjalanan::class);
    }

    public function penginapan(): BelongsTo
    {
        return $this->belongsTo(Penginapan::class);
    }

    public function tipeKamar(): BelongsTo
    {
        return $this->belongsTo(TipeKamar::class);
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function getJumlahMalamAttribute(): int
    {
        return (int) round($this->tanggal_masuk->diffInDays($this->tanggal_keluar, true));
    }

    /** R5.1: estimasi biaya = harga per malam x jumlah malam. */
    public static function hitungEstimasi(int|float $hargaPerMalam, $masuk, $keluar): int
    {
        $malam = (int) round(
            Carbon::parse($masuk)->startOfDay()->diffInDays(Carbon::parse($keluar)->startOfDay(), true)
        );

        return (int) round($hargaPerMalam * $malam);
    }

    /** Contoh: BK-028 */
    public function getKodeAttribute(): string
    {
        return 'BK-' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    /** Contoh: "12–15 Des 2026". */
    public function getRentangTanggalAttribute(): string
    {
        $masuk = $this->tanggal_masuk;
        $keluar = $this->tanggal_keluar;

        if ($masuk->year !== $keluar->year) {
            return $masuk->translatedFormat('j M Y') . '–' . $keluar->translatedFormat('j M Y');
        }

        return $masuk->month === $keluar->month
            ? $masuk->translatedFormat('j') . '–' . $keluar->translatedFormat('j M Y')
            : $masuk->translatedFormat('j M') . '–' . $keluar->translatedFormat('j M Y');
    }

    /** AB4: pengguna hanya boleh membatalkan saat status masih menunggu. */
    public function bisaDibatalkan(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function getLabelStatusAttribute(): string
    {
        return ucfirst($this->status);
    }
}
