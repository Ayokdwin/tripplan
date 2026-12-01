<?php

namespace App\Services;

class DistanceService
{
    private const RADIUS_BUMI_KM = 6371.0;

    /** Jarak garis lurus (km) antara dua titik koordinat, rumus Haversine. */
    public function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 2 * self::RADIUS_BUMI_KM * asin(min(1.0, sqrt($a)));
    }

    /** Waktu tempuh (menit) = jarak Haversine x faktor jalan / kecepatan rata-rata. */
    public function waktuTempuhMenit(float $kmHaversine): int
    {
        $kmJalan = $kmHaversine * (float) config('itinerary.faktor_jalan', 1.3);
        $kecepatan = (float) config('itinerary.kecepatan_kmh', 30);

        return (int) round($kmJalan / $kecepatan * 60);
    }

    /**
     * Jarak rata-rata dari satu titik (mis. penginapan) ke sekumpulan destinasi (R4.1).
     * Mengembalikan null bila tidak ada destinasi.
     */
    public function jarakRataRata(float $lat, float $lng, iterable $destinasi): ?float
    {
        $total = 0.0;
        $jumlah = 0;

        foreach ($destinasi as $d) {
            $total += $this->haversine($lat, $lng, (float) $d->latitude, (float) $d->longitude);
            $jumlah++;
        }

        return $jumlah > 0 ? $total / $jumlah : null;
    }
}
