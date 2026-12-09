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
        'jam_mulai', 'jam_selesai', 'jarak_dari_sebelumnya',
        'terjadwal',
    ];

    protected $casts = [
        'hari_ke' => 'integer',
        'urutan' => 'integer',
        'jarak_dari_sebelumnya' => 'float',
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
