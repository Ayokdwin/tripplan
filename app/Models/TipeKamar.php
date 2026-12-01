<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';
    
    protected $fillable = ['penginapan_id', 'nama_tipe', 'harga_per_malam'];

    protected $casts = [
        'kapasitas' => 'integer',
        'harga_per_malam' => 'integer',
    ];

    public function penginapan(): BelongsTo
    {
        return $this->belongsTo(Penginapan::class);
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
