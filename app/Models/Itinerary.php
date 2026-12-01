<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Itinerary extends Model
{
    protected $table = 'itinerary';

    protected $fillable = ['perjalanan_id', 'dibuat_pada', 'catatan'];

    protected $casts = ['dibuat_pada' => 'date'];

    protected static function booted(): void
    {
        static::creating(function (self $itinerary) {
            $itinerary->dibuat_pada ??= now()->toDateString();
        });
    }

    public function perjalanan(): BelongsTo
    {
        return $this->belongsTo(Perjalanan::class);
    }

    public function item(): HasMany
    {
        return $this->hasMany(ItineraryItem::class)
            ->orderBy('hari_ke')
            ->orderBy('urutan');
    }
}
