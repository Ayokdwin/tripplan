<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kota extends Model
{
    protected $table = 'kota';

    protected $fillable = ['nama', 'slug', 'latitude', 'longitude', 'gambar'];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function destinasi()
    {
        return $this->hasMany(Destinasi::class, 'kota_id');
    }

    public function penginapan()
    {
        return $this->hasMany(Penginapan::class, 'kota_id');
    }

    public function perjalanan(): HasMany
    {
        return $this->hasMany(Perjalanan::class);
    }

    /** R8.1: kota yang masih punya destinasi atau penginapan tidak boleh dihapus. */
    public function bisaDihapus(): bool
    {
        return ! $this->destinasi()->exists() && ! $this->penginapan()->exists();
    }
}
