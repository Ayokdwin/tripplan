<?php

namespace Database\Seeders;

use App\Models\Kota;
use App\Models\Penginapan;
use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class PenginapanSeeder extends Seeder
{
    public function run(): void
    {
        // Nama penginapan adalah data contoh (studi kasus), bukan usaha nyata.
        $data = [
            'Yogyakarta' => [
                ['Hotel dekat Malioboro', 'Jl. Malioboro, Yogyakarta', -7.7931, 110.3654, 'AC, Wi-Fi, sarapan, kolam renang',
                    [['Standar', 450000], ['Deluxe', 650000]]],
                ['Wisma di Prawirotaman', 'Prawirotaman, Yogyakarta', -7.8190, 110.3680, 'AC, Wi-Fi, kolam renang, sarapan',
                    [['Standar', 350000], ['Keluarga', 550000]]],
                ['Homestay keluarga', 'Kota Yogyakarta', -7.8010, 110.3700, 'Kipas angin, Wi-Fi, dapur bersama',
                    [['Kamar tunggal', 200000], ['Kamar keluarga', 350000]]],
                ['Apartemen pusat kota', 'Pusat Yogyakarta', -7.7890, 110.3610, 'AC, Wi-Fi, dapur, ruang tamu',
                    [['Studio', 400000], ['Dua kamar', 700000]]],
            ],
            'Denpasar' => [
                ['Hotel Sanur Asri', 'Sanur, Denpasar', -8.6790, 115.2640, 'AC, Wi-Fi, sarapan, dekat pantai',
                    [['Standar', 500000], ['Deluxe', 750000]]],
                ['Villa Kuta Tenang', 'Kuta, Badung', -8.7200, 115.1700, 'AC, Wi-Fi, kolam renang pribadi',
                    [['Villa satu kamar', 900000], ['Villa dua kamar', 1500000]]],
                ['Homestay Ubud Hijau', 'Ubud, Gianyar', -8.5069, 115.2625, 'Kipas angin, Wi-Fi, sarapan',
                    [['Kamar tunggal', 300000], ['Kamar keluarga', 500000]]],
            ],
            'Bandung' => [
                ['Hotel Braga Asri', 'Jl. Braga, Bandung', -6.9170, 107.6100, 'AC, Wi-Fi, sarapan',
                    [['Standar', 400000], ['Deluxe', 600000]]],
                ['Villa Lembang Sejuk', 'Lembang, Bandung Barat', -6.8120, 107.6180, 'Pemanas air, Wi-Fi, dapur',
                    [['Villa dua kamar', 1000000], ['Villa empat kamar', 1800000]]],
                ['Penginapan Dago Hijau', 'Dago, Bandung', -6.8850, 107.6130, 'AC, Wi-Fi, parkir',
                    [['Standar', 350000], ['Keluarga', 500000]]],
            ],
        ];

        foreach ($data as $namaKota => $daftar) {
            $kota = Kota::where('nama_kota', $namaKota)->firstOrFail();

            foreach ($daftar as [$nama, $alamat, $lat, $lng, $fasilitas, $kamar]) {
                $penginapan = Penginapan::create([
                    'kota_id'    => $kota->id,
                    'nama'       => $nama,
                    'alamat'     => $alamat,
                    'latitude'   => $lat,
                    'longitude'  => $lng,
                    'fasilitas'  => $fasilitas,
                ]);

                foreach ($kamar as [$namaTipe, $harga]) {
                    TipeKamar::create([
                        'penginapan_id'   => $penginapan->id,
                        'nama_tipe'       => $namaTipe,
                        'harga_per_malam' => $harga,
                    ]);
                }
            }
        }
    }
}
