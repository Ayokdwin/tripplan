<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\Kota;
use Illuminate\Database\Seeder;

class DataWisataSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan: nama, kategori, lat, lng, harga tiket, buka, tutup, durasi (menit), rating
        $data = [
            [
                'nama_kota' => 'Yogyakarta', 'provinsi' => 'DI Yogyakarta', 'lat' => -7.7956, 'lng' => 110.3695,
                'tempat' => [
                    ['Candi Borobudur',          'Wisata sejarah',   -7.6079, 110.2038, 50000, '06:30', '17:00', 150, 4.8],
                    ['Candi Prambanan',          'Kompleks candi',   -7.7520, 110.4915, 50000, '06:30', '17:00', 120, 4.7],
                    ['Keraton Yogyakarta',       'Warisan budaya',   -7.8053, 110.3642, 15000, '09:00', '14:00',  90, 4.5],
                    ['Taman Sari',               'Warisan budaya',   -7.8100, 110.3594, 15000, '09:00', '15:00',  75, 4.4],
                    ['Jalan Malioboro',          'Jelajah kota',     -7.7926, 110.3658,     0, '08:00', '22:00', 120, 4.5],
                    ['Tugu Yogyakarta',          'Jelajah kota',     -7.7828, 110.3671,     0, '06:00', '22:00',  30, 4.3],
                    ['Museum Benteng Vredeburg', 'Wisata sejarah',   -7.8002, 110.3664,  5000, '08:30', '15:30',  75, 4.4],
                    ['Pantai Parangtritis',      'Wisata pantai',    -8.0251, 110.3295, 10000, '06:00', '18:00', 120, 4.3],
                    ['HeHa Sky View',            'Pemandangan alam', -7.8431, 110.4789, 20000, '10:00', '22:00',  90, 4.4],
                    ['Candi Ratu Boko',          'Wisata sejarah',   -7.7704, 110.4890, 50000, '06:30', '17:00',  90, 4.5],
                    ['Hutan Pinus Mangunan',     'Wisata alam',      -7.9318, 110.4290, 10000, '08:00', '17:00',  90, 4.3],
                    ['Taman Pintar',             'Wisata keluarga',  -7.8003, 110.3680, 10000, '08:00', '15:30', 120, 4.2],
                ],
            ],
            [
                'nama_kota' => 'Denpasar', 'provinsi' => 'Bali', 'lat' => -8.6705, 'lng' => 115.2126,
                'tempat' => [
                    ['Pantai Kuta',               'Wisata pantai',    -8.7184, 115.1686,      0, '06:00', '20:00',  90, 4.4],
                    ['Pura Tanah Lot',            'Wisata budaya',    -8.6212, 115.0868,  60000, '07:00', '19:00',  90, 4.6],
                    ['Pura Ulun Danu Beratan',    'Wisata budaya',    -8.2751, 115.1668,  75000, '07:00', '18:00',  90, 4.6],
                    ['Tegallalang Rice Terrace',  'Pemandangan alam', -8.4312, 115.2793,  15000, '08:00', '18:00',  75, 4.5],
                    ['Pura Luhur Uluwatu',        'Wisata budaya',    -8.8291, 115.0849,  50000, '09:00', '18:00',  90, 4.6],
                    ['Pantai Sanur',              'Wisata pantai',    -8.6780, 115.2630,      0, '06:00', '20:00',  90, 4.3],
                    ['Garuda Wisnu Kencana',      'Wisata budaya',    -8.8105, 115.1675, 125000, '09:00', '21:00', 120, 4.5],
                    ['Sacred Monkey Forest Ubud', 'Wisata alam',      -8.5188, 115.2589,  80000, '09:00', '18:00',  90, 4.5],
                ],
            ],
            [
                'nama_kota' => 'Bandung', 'provinsi' => 'Jawa Barat', 'lat' => -6.9175, 'lng' => 107.6191,
                'tempat' => [
                    ['Gedung Sate',             'Wisata sejarah',   -6.9025, 107.6188,   5000, '09:00', '15:00',  60, 4.4],
                    ['Jalan Braga',             'Jelajah kota',     -6.9176, 107.6094,      0, '08:00', '22:00',  90, 4.3],
                    ['Saung Angklung Udjo',     'Wisata budaya',    -6.8979, 107.6538, 100000, '09:00', '17:00', 120, 4.6],
                    ['Tangkuban Parahu',        'Pemandangan alam', -6.7596, 107.6098,  30000, '08:00', '17:00', 120, 4.4],
                    ['Farmhouse Lembang',       'Wisata keluarga',  -6.8321, 107.6046,  30000, '09:00', '18:00',  90, 4.2],
                    ['Dusun Bambu',             'Wisata alam',      -6.7898, 107.5593,  25000, '09:00', '18:00', 120, 4.4],
                    ['Kawah Putih',             'Pemandangan alam', -7.1663, 107.4020,  30000, '07:00', '17:00', 120, 4.5],
                    ['Floating Market Lembang', 'Wisata keluarga',  -6.8123, 107.6190,  25000, '09:00', '17:00',  90, 4.1],
                ],
            ],
            // Lombok sengaja belum punya destinasi: tampil sebagai "Belum tersedia" di beranda.
            [
                'nama_kota' => 'Lombok', 'provinsi' => 'Nusa Tenggara Barat', 'lat' => -8.5833, 'lng' => 116.1167,
                'tempat' => [],
            ],
        ];

        foreach ($data as $k) {
            $kota = Kota::create([
                'nama_kota' => $k['nama_kota'],
                'provinsi'  => $k['provinsi'],
                'latitude'  => $k['lat'],
                'longitude' => $k['lng'],
            ]);

            foreach ($k['tempat'] as [$nama, $kategori, $lat, $lng, $harga, $buka, $tutup, $durasi, $rating]) {
                Destinasi::create([
                    'kota_id'          => $kota->id,
                    'nama'             => $nama,
                    'kategori'         => $kategori,
                    'latitude'         => $lat,
                    'longitude'        => $lng,
                    'harga_tiket'      => $harga,
                    'jam_buka'         => $buka,
                    'jam_tutup'        => $tutup,
                    'durasi_kunjungan' => $durasi,
                    'rating'           => $rating,
                ]);
            }
        }
    }
}
