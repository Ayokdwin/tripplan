<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItineraryItem extends Model
{
    protected $table = 'itinerary_item';

    protected $fillable = [
        'itinerary_id', 'destinasi_id',
        'hari_ke', 'urutan',
        'jam_tiba', 'jam_selesai', 'waktu_tempuh_menit',
        'terjadwal',
    ];

    protected $casts = [
        'hari_ke' => 'integer',
        'urutan' => 'integer',
        'waktu_tempuh_menit' => 'integer',
        'terjadwal' => 'boolean',
    ];

    public function itinerary(): BelongsTo
    {
        return $this->belongsTo(Itinerary::class);
    }

    public function destinasi(): BelongsTo
    {
        return $this->belongsTo(Destinasi::class);
    }
}
