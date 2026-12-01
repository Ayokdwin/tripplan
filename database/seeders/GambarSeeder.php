<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\Kota;
use App\Models\Penginapan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GambarSeeder extends Seeder
{
    /** Mengisi kolom gambar bila berkas dengan nama slug-nya ada di public/images. */
    public function run(): void
    {
        $this->isi(Kota::all(), 'nama_kota', 'gambar', 'images/kota');
        $this->isi(Destinasi::all(), 'nama', 'gambar', 'images/destinasi');
        $this->isi(Penginapan::all(), 'nama', 'foto', 'images/penginapan');
    }

    private function isi($daftar, string $sumber, string $kolom, string $folder): void
    {
        foreach ($daftar as $model) {
            foreach (['jpg', 'jpeg', 'webp', 'png'] as $ekstensi) {
                $path = $folder . '/' . Str::slug($model->$sumber) . '.' . $ekstensi;

                if (file_exists(public_path($path))) {
                    $model->forceFill([$kolom => $path])->save();
                    break;
                }
            }
        }
    }
}
