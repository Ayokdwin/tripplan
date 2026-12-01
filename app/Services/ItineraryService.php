<?php

namespace App\Services;

use App\Models\Destinasi;
use App\Models\Itinerary;
use App\Models\ItineraryItem;
use App\Models\Perjalanan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItineraryService
{
    public function __construct(private DistanceService $jarak)
    {
    }

    /* =====================================================================
     |  1. SUSUN OTOMATIS (R6.1 - R6.4)
     |  Mode KETAT: destinasi yang tidak muat tidak dipaksa masuk,
     |  melainkan ditandai "belum terjadwal".
     * ===================================================================== */

    /** @return array{itinerary: Itinerary, belum: int} */
    public function susun(Perjalanan $perjalanan): array
    {
        $destinasi = $perjalanan->destinasi()->get();
        $jumlahHari = (int) $perjalanan->jumlah_hari;
        $maks = (int) config('itinerary.maks_per_hari', 4);

        // 1) Rantai kedekatan: mulai dari pilihan pertama, lanjut ke tempat terdekat.
        $rantai = $this->rantaiTerdekat($destinasi);
        $indeks = [];
        foreach ($rantai as $i => $d) {
            $indeks[$d->id] = $i;
        }

        // 2) Potong rantai menjadi kelompok per hari (maks. 4 per hari, AB3).
        $kapasitas = $jumlahHari * $maks;
        $muat = min(count($rantai), $kapasitas);
        $dijadwalkan = array_slice($rantai, 0, $muat);
        $belum = array_slice($rantai, $muat); // melebihi kapasitas total

        $dasar = intdiv($muat, $jumlahHari);
        $lebih = $muat % $jumlahHari;
        $hariDest = [];
        $offset = 0;

        for ($h = 1; $h <= $jumlahHari; $h++) {
            $ukuran = $dasar + ($h <= $lebih ? 1 : 0);
            $kelompok = array_slice($dijadwalkan, $offset, $ukuran);
            $offset += $ukuran;
            $hariDest[$h] = $this->urutkanJamBuka($kelompok, $indeks); // R6.3
        }

        // 3) Jadwalkan ketat; yang bentrok jam buka/tutup dikeluarkan.
        foreach ($hariDest as $h => $kelompok) {
            $hasil = $this->jadwalkan($kelompok, true);
            $hariDest[$h] = array_map(fn ($b) => $b['destinasi'], $hasil['baris']);
            foreach ($hasil['gagal'] as $g) {
                $belum[] = $g;
            }
        }

        // 4) Coba tempatkan ulang yang gagal ke hari lain yang masih muat.
        $masihBelum = [];
        foreach ($belum as $d) {
            if (! $this->cobaTempatkan($d, $hariDest, $maks, $indeks)) {
                $masihBelum[] = $d;
            }
        }

        // 5) Simpan.
        return DB::transaction(function () use ($perjalanan, $hariDest, $masihBelum) {
            $itinerary = Itinerary::firstOrCreate(['perjalanan_id' => $perjalanan->id]);

            ItineraryItem::where('itinerary_id', $itinerary->id)->delete();

            foreach ($hariDest as $hari => $kelompok) {
                $hasil = $this->jadwalkan($kelompok, true);
                foreach ($hasil['baris'] as $i => $b) {
                    ItineraryItem::create([
                        'itinerary_id'          => $itinerary->id,
                        'destinasi_id'          => $b['destinasi']->id,
                        'hari_ke'               => $hari,
                        'urutan'                => $i + 1,
                        'jam_mulai'             => $this->jamDb($b['mulai']),
                        'jam_selesai'           => $this->jamDb($b['selesai']),
                        'jarak_dari_sebelumnya' => $b['jarak'] !== null ? round($b['jarak'], 2) : null,
                        'terjadwal'             => true,
                    ]);
                }
            }

            foreach ($masihBelum as $d) {
                ItineraryItem::create([
                    'itinerary_id' => $itinerary->id,
                    'destinasi_id' => $d->id,
                    'terjadwal'    => false,
                ]);
            }

            // Hasil susunan baru berstatus draft sampai pengguna menyimpannya.
            $perjalanan->update(['status' => Perjalanan::STATUS_DRAFT]);

            return ['itinerary' => $itinerary, 'belum' => count($masihBelum)];
        });
    }

    /* =====================================================================
     |  2. EDIT MANUAL (R6.6)
     |  Mode LONGGAR: perubahan pengguna tidak ditolak; hari yang terdampak
     |  dihitung ulang dan pelanggaran dikembalikan sebagai peringatan.
     * ===================================================================== */

    /**
     * @param  int  $hari    0 = belum terjadwal
     * @param  int  $posisi  mulai dari 1
     * @return string[]      daftar peringatan
     */
    public function pindah(ItineraryItem $item, int $hari, int $posisi): array
    {
        return DB::transaction(function () use ($item, $hari, $posisi) {
            $itinerary = $item->itinerary;
            $asal = $item->terjadwal ? (int) $item->hari_ke : 0;

            if ($hari === 0) {
                $item->update([
                    'hari_ke' => null, 'urutan' => null,
                    'jam_mulai' => null, 'jam_selesai' => null,
                    'jarak_dari_sebelumnya' => null, 'terjadwal' => false,
                ]);
            } else {
                $ids = ItineraryItem::where('itinerary_id', $itinerary->id)
                    ->where('terjadwal', true)
                    ->where('hari_ke', $hari)
                    ->where('id', '!=', $item->id)
                    ->orderBy('urutan')
                    ->pluck('id')
                    ->all();

                array_splice($ids, max(0, $posisi - 1), 0, [$item->id]);

                foreach ($ids as $i => $id) {
                    ItineraryItem::whereKey($id)->update([
                        'hari_ke' => $hari,
                        'urutan' => $i + 1,
                        'terjadwal' => true,
                    ]);
                }
            }

            $peringatan = [];
            if ($asal > 0 && $asal !== $hari) {
                $peringatan = array_merge($peringatan, $this->hitungUlangHari($itinerary, $asal));
            }
            if ($hari > 0) {
                $peringatan = array_merge($peringatan, $this->hitungUlangHari($itinerary, $hari));
            }

            return $peringatan;
        });
    }

    /** @return string[] */
    public function hapus(ItineraryItem $item): array
    {
        $itinerary = $item->itinerary;
        $hari = $item->terjadwal ? (int) $item->hari_ke : 0;

        $item->delete();

        return $hari > 0 ? $this->hitungUlangHari($itinerary, $hari) : [];
    }

    /**
     * Hitung ulang jam dan jarak satu hari berdasarkan urutan yang ada.
     *
     * @return string[]
     */
    public function hitungUlangHari(Itinerary $itinerary, int $hari): array
    {
        $items = ItineraryItem::with('destinasi')
            ->where('itinerary_id', $itinerary->id)
            ->where('terjadwal', true)
            ->where('hari_ke', $hari)
            ->orderBy('urutan')
            ->get();

        $hasil = $this->jadwalkan($items->map(fn ($i) => $i->destinasi)->all(), false);

        foreach ($items->values() as $i => $item) {
            $b = $hasil['baris'][$i];
            $item->update([
                'urutan'                => $i + 1,
                'jam_mulai'             => $this->jamDb($b['mulai']),
                'jam_selesai'           => $this->jamDb($b['selesai']),
                'jarak_dari_sebelumnya' => $b['jarak'] !== null ? round($b['jarak'], 2) : null,
            ]);
        }

        $peringatan = array_map(fn ($p) => "Hari {$hari}: {$p}", $hasil['peringatan']);

        $maks = (int) config('itinerary.maks_per_hari', 4);
        if ($items->count() > $maks) {
            $peringatan[] = "Hari {$hari} berisi {$items->count()} tempat, melebihi batas {$maks} tempat per hari.";
        }

        return $peringatan;
    }

    /* =====================================================================
     |  3. INTI PENJADWALAN SATU HARI (R6.3)
     * ===================================================================== */

    /**
     * Susun jam untuk satu hari, mengikuti urutan yang diberikan.
     * Mulai pukul jam_mulai; tiba = selesai sebelumnya + waktu tempuh;
     * bila tiba sebelum jam buka, menunggu sampai jam buka.
     *
     * @param  Destinasi[]  $daftar
     * @param  bool  $ketat  true: yang tidak muat dikeluarkan (gagal);
     *                       false: tetap dijadwalkan dan diberi peringatan.
     * @return array{baris: array, gagal: Destinasi[], peringatan: string[]}
     */
    private function jadwalkan(array $daftar, bool $ketat): array
    {
        $t = $this->menit(config('itinerary.jam_mulai', '08:00'));
        $batas = $this->menit(config('itinerary.jam_selesai_maks', '18:00'));

        $baris = [];
        $gagal = [];
        $peringatan = [];
        $sebelumnya = null;

        foreach ($daftar as $d) {
            $km = null;
            $tempuh = 0;
            if ($sebelumnya) {
                $km = $this->jarak->haversine(
                    (float) $sebelumnya->latitude, (float) $sebelumnya->longitude,
                    (float) $d->latitude, (float) $d->longitude
                );
                $tempuh = $this->jarak->waktuTempuhMenit($km);
            }

            $buka = $this->menit($d->jam_buka);
            $tutup = $this->menit($d->jam_tutup);
            if ($tutup <= $buka) {
                $tutup += 1440; // buka melewati tengah malam
            }

            $tiba = $t + $tempuh;
            $mulai = max($tiba, $buka);
            $selesai = $mulai + (int) $d->durasi_kunjungan;

            $lewatTutup = $selesai > $tutup;
            $lewatBatas = $selesai > $batas;

            if (($lewatTutup || $lewatBatas) && $ketat) {
                $gagal[] = $d;
                continue; // tidak memajukan waktu dan tidak mengubah posisi sebelumnya
            }

            if ($lewatTutup) {
                $peringatan[] = "{$d->nama} selesai pukul {$this->jamTeks($selesai)}, melewati jam tutup ({$this->jamTeks($tutup)}).";
            } elseif ($lewatBatas) {
                $peringatan[] = "{$d->nama} selesai pukul {$this->jamTeks($selesai)}, melewati batas kegiatan {$this->jamTeks($batas)}.";
            }

            $baris[] = [
                'destinasi' => $d,
                'mulai'     => $mulai,
                'selesai'   => $selesai,
                'jarak'     => $km,
            ];

            $t = $selesai;
            $sebelumnya = $d;
        }

        return ['baris' => $baris, 'gagal' => $gagal, 'peringatan' => $peringatan];
    }

    /* =====================================================================
     |  4. PENGELOMPOKAN (R6.2)
     * ===================================================================== */

    /**
     * Rantai kedekatan (nearest neighbour): mulai dari pilihan pertama pengguna,
     * lalu selalu ke destinasi terdekat yang belum dikunjungi.
     * Bagian-bagian berurutan dari rantai membentuk kelompok yang berdekatan.
     *
     * @return Destinasi[]
     */
    private function rantaiTerdekat(Collection $destinasi): array
    {
        $sisa = $destinasi->values()->all();
        if ($sisa === []) {
            return [];
        }

        $rantai = [array_shift($sisa)];

        while ($sisa !== []) {
            $akhir = end($rantai);
            $terdekat = 0;
            $jarakTerdekat = PHP_FLOAT_MAX;

            foreach ($sisa as $i => $d) {
                $km = $this->jarak->haversine(
                    (float) $akhir->latitude, (float) $akhir->longitude,
                    (float) $d->latitude, (float) $d->longitude
                );
                if ($km < $jarakTerdekat) {
                    $jarakTerdekat = $km;
                    $terdekat = $i;
                }
            }

            $rantai[] = $sisa[$terdekat];
            array_splice($sisa, $terdekat, 1);
        }

        return $rantai;
    }

    /** Urutkan kelompok satu hari menurut jam buka; seri dipecah oleh urutan rantai. */
    private function urutkanJamBuka(array $kelompok, array $indeks): array
    {
        usort($kelompok, fn ($a, $b) => [$this->menit($a->jam_buka), $indeks[$a->id]]
            <=> [$this->menit($b->jam_buka), $indeks[$b->id]]);

        return $kelompok;
    }

    /** Coba sisipkan destinasi ke hari terdekat yang masih muat (kapasitas dan jam buka). */
    private function cobaTempatkan(Destinasi $d, array &$hariDest, int $maks, array $indeks): bool
    {
        $urutHari = array_keys($hariDest);
        usort($urutHari, fn ($a, $b) => $this->jarakKeHari($d, $hariDest[$a])
            <=> $this->jarakKeHari($d, $hariDest[$b]));

        foreach ($urutHari as $h) {
            if (count($hariDest[$h]) >= $maks) {
                continue;
            }

            $kandidat = $this->urutkanJamBuka([...$hariDest[$h], $d], $indeks);

            if ($this->jadwalkan($kandidat, true)['gagal'] === []) {
                $hariDest[$h] = $kandidat;

                return true;
            }
        }

        return false;
    }

    private function jarakKeHari(Destinasi $d, array $kelompok): float
    {
        if ($kelompok === []) {
            return PHP_FLOAT_MAX;
        }

        $min = PHP_FLOAT_MAX;
        foreach ($kelompok as $k) {
            $min = min($min, $this->jarak->haversine(
                (float) $d->latitude, (float) $d->longitude,
                (float) $k->latitude, (float) $k->longitude
            ));
        }

        return $min;
    }

    /* =====================================================================
     |  5. PEMBANTU WAKTU
     * ===================================================================== */

    /** "08:30" atau "08:30:00" menjadi menit sejak 00.00. */
    private function menit(string $jam): int
    {
        [$j, $m] = array_map('intval', explode(':', $jam));

        return $j * 60 + $m;
    }

    /** Menit menjadi "HH:MM:00" untuk kolom TIME. */
    private function jamDb(int $menit): string
    {
        $menit %= 1440;

        return sprintf('%02d:%02d:00', intdiv($menit, 60), $menit % 60);
    }

    /** Menit menjadi "HH.MM" untuk pesan peringatan. */
    private function jamTeks(int $menit): string
    {
        $menit %= 1440;

        return sprintf('%02d.%02d', intdiv($menit, 60), $menit % 60);
    }
}
