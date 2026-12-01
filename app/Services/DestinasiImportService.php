<?php

namespace App\Services;

use App\Models\Destinasi;
use App\Models\Kota;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class DestinasiImportService
{
    /** Kolom wajib pada baris judul berkas CSV. */
    public const KOLOM = [
        'name', 'city', 'category', 'latitude', 'longitude',
        'ticket_price', 'opening_hours', 'visit_duration', 'rating',
    ];

    public const MAKS_BARIS = 1000;

    /**
     * Impor destinasi dari berkas CSV (R8.6).
     * Baris valid disimpan, baris tidak valid dilaporkan beserta alasannya.
     *
     * @return array{total:int, berhasil:int, gagal:array<int,array{baris:int,nama:string,alasan:string}>}
     */
    public function impor(string $path): array
    {
        $handle = @fopen($path, 'rb');
        if (! $handle) {
            throw new InvalidArgumentException('Berkas tidak dapat dibaca.');
        }

        try {
            $judul = fgets($handle);
            if ($judul === false || trim($judul) === '') {
                throw new InvalidArgumentException('Berkas kosong.');
            }

            $judul = preg_replace('/^\xEF\xBB\xBF/', '', $judul);          // buang BOM
            $pemisah = substr_count($judul, ';') > substr_count($judul, ',') ? ';' : ',';
            $header = array_map(fn ($h) => strtolower(trim((string) $h)), str_getcsv($judul, $pemisah));

            $hilang = array_values(array_diff(self::KOLOM, $header));
            if ($hilang) {
                throw new InvalidArgumentException('Kolom wajib tidak ditemukan: ' . implode(', ', $hilang) . '.');
            }

            $kota = Kota::all()->keyBy(fn ($k) => mb_strtolower(trim($k->nama_kota)));

            // Destinasi yang sudah ada (kota + nama) untuk mendeteksi duplikat.
            $sudah = Destinasi::query()->get(['kota_id', 'nama'])
                ->mapWithKeys(fn ($d) => [$d->kota_id . '|' . mb_strtolower(trim($d->nama)) => true])
                ->all();

            $total = 0;
            $berhasil = 0;
            $gagal = [];
            $baris = 1; // nomor baris di berkas; baris 1 = judul

            DB::beginTransaction();
            try {
                while (($rec = fgetcsv($handle, 0, $pemisah)) !== false) {
                    $baris++;

                    if (count(array_filter($rec, fn ($v) => trim((string) $v) !== '')) === 0) {
                        continue; // lewati baris kosong
                    }

                    if (++$total > self::MAKS_BARIS) {
                        throw new InvalidArgumentException('Maksimal ' . self::MAKS_BARIS . ' baris data per berkas.');
                    }

                    $nilai = [];
                    foreach ($header as $i => $nama) {
                        $nilai[$nama] = trim((string) ($rec[$i] ?? ''));
                    }

                    [$data, $galat] = $this->periksa($nilai, $kota, $sudah);

                    if ($galat) {
                        $gagal[] = [
                            'baris'  => $baris,
                            'nama'   => $nilai['name'] !== '' ? $nilai['name'] : '(tanpa nama)',
                            'alasan' => implode(' ', $galat),
                        ];
                        continue;
                    }

                    Destinasi::create($data);
                    $sudah[$data['kota_id'] . '|' . mb_strtolower($data['nama'])] = true;
                    $berhasil++;
                }

                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                throw $e;
            }

            return ['total' => $total, 'berhasil' => $berhasil, 'gagal' => $gagal];
        } finally {
            fclose($handle);
        }
    }

    /** @return array{0: array<string,mixed>, 1: array<int,string>} [data siap simpan, daftar galat] */
    private function periksa(array $v, $kota, array $sudah): array
    {
        $galat = [];

        // Jam buka: "08:00-17:00" (juga menerima "08.00 - 17.00" dan tanda "–").
        $jamBuka = $jamTutup = null;
        if (preg_match('/^(\d{1,2})[:.](\d{2})\s*[-–]\s*(\d{1,2})[:.](\d{2})$/u', $v['opening_hours'], $m)) {
            $jamBuka = sprintf('%02d:%02d', $m[1], $m[2]);
            $jamTutup = sprintf('%02d:%02d', $m[3], $m[4]);
        } elseif ($v['opening_hours'] === '') {
            $galat[] = 'Kolom opening_hours wajib diisi.';
        } else {
            $galat[] = 'Format opening_hours harus JJ:MM-JJ:MM, contoh 08:00-17:00.';
        }

        $masuk = [
            'nama'             => $v['name'],
            'kategori'         => $v['category'],
            'latitude'         => str_replace(',', '.', $v['latitude']),
            'longitude'        => str_replace(',', '.', $v['longitude']),
            'harga_tiket'      => $this->angkaBulat($v['ticket_price']),
            'durasi_kunjungan' => $v['visit_duration'],
            'rating'           => str_replace(',', '.', $v['rating']),
        ];
        $aturan = [
            'nama'             => ['required', 'string', 'max:150'],
            'kategori'         => ['required', 'string', 'max:50'],
            'latitude'         => ['required', 'numeric', 'between:-90,90'],
            'longitude'        => ['required', 'numeric', 'between:-180,180'],
            'harga_tiket'      => ['required', 'integer', 'min:0'],
            'durasi_kunjungan' => ['required', 'integer', 'between:5,720'],
            'rating'           => ['required', 'numeric', 'between:0,5'],
        ];

        if ($jamBuka !== null) {
            $masuk += ['jam_buka' => $jamBuka, 'jam_tutup' => $jamTutup];
            $aturan += [
                'jam_buka'  => ['required', 'date_format:H:i'],
                'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka'],
            ];
        }

        $validator = Validator::make($masuk, $aturan, [
            'required'                => 'Kolom :attribute wajib diisi.',
            'numeric'                 => 'Kolom :attribute harus berupa angka.',
            'integer'                 => 'Kolom :attribute harus berupa bilangan bulat.',
            'between.numeric'         => 'Kolom :attribute harus antara :min dan :max.',
            'min.numeric'             => 'Kolom :attribute tidak boleh kurang dari :min.',
            'max.string'              => 'Kolom :attribute terlalu panjang (maks. :max karakter).',
            'date_format'             => 'Format jam pada kolom opening_hours tidak valid.',
            'jam_tutup.after'         => 'Jam tutup pada opening_hours harus setelah jam buka.',
        ], [
            'nama' => 'name', 'kategori' => 'category', 'harga_tiket' => 'ticket_price',
            'durasi_kunjungan' => 'visit_duration',
        ]);

        foreach ($validator->errors()->all() as $pesan) {
            $galat[] = $pesan;
        }

        // Kota harus sudah terdaftar di Data kota.
        $k = null;
        if ($v['city'] === '') {
            $galat[] = 'Kolom city wajib diisi.';
        } else {
            $k = $kota->get(mb_strtolower($v['city']));
            if (! $k) {
                $galat[] = 'Kota "' . $v['city'] . '" belum terdaftar di Data kota.';
            }
        }

        // Duplikat (di basis data maupun di berkas yang sama).
        if ($k && $v['name'] !== '' && isset($sudah[$k->id . '|' . mb_strtolower($v['name'])])) {
            $galat[] = 'Destinasi sudah ada di ' . $k->nama_kota . '.';
        }

        if ($galat) {
            return [[], $galat];
        }

        return [[
            'kota_id'          => $k->id,
            'nama'             => $v['name'],
            'kategori'         => $v['category'],
            'latitude'         => (float) $masuk['latitude'],
            'longitude'        => (float) $masuk['longitude'],
            'harga_tiket'      => (int) $masuk['harga_tiket'],
            'jam_buka'         => $jamBuka,
            'jam_tutup'        => $jamTutup,
            'durasi_kunjungan' => (int) $v['visit_duration'],
            'rating'           => (float) $masuk['rating'],
        ], []];
    }

    /** "Rp 50.000" atau "50.000" atau "50000" menjadi "50000"; selain itu dikembalikan apa adanya. */
    private function angkaBulat(string $teks): string
    {
        $bersih = trim(preg_replace('/^(rp\.?)\s*/i', '', $teks));

        if (preg_match('/^\d{1,3}(\.\d{3})+$/', $bersih)) {
            return str_replace('.', '', $bersih);
        }

        return $bersih;
    }
}
