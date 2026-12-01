<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\Kota;
use App\Models\Perjalanan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PerjalananDemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'nadia@contoh.id')->firstOrFail();
        $kota = Kota::where('nama_kota', 'Yogyakarta')->firstOrFail();

        $perjalanan = Perjalanan::create([
            'user_id'           => $user->id,
            'kota_id'           => $kota->id,
            'judul'             => 'Akhir pekan di Yogyakarta',
            'tanggal_mulai'     => '2026-12-12',
            'jumlah_hari'       => 3,
            'batas_harga_tiket' => 100000,
            'minat'             => ['Wisata sejarah', 'Warisan budaya', 'Jelajah kota'],
            'status'            => Perjalanan::STATUS_DRAFT,
        ]);

        $pilihan = ['Jalan Malioboro', 'Taman Sari', 'Candi Prambanan', 'Candi Borobudur'];

        foreach ($pilihan as $i => $nama) {
            $destinasi = Destinasi::where('kota_id', $kota->id)->where('nama', $nama)->firstOrFail();
            $perjalanan->destinasi()->attach($destinasi->id, ['urutan' => $i + 1]);
        }
    }
}
