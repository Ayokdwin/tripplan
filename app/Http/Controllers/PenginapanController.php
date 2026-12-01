<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use App\Models\Perjalanan;
use App\Services\DistanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PenginapanController extends Controller
{
    /** Layar 09: daftar penginapan, diurutkan dari yang terdekat ke tempat kunjungan (R4.1). */
    public function index(Request $request, Perjalanan $perjalanan, DistanceService $jarak): View
    {
        abort_unless($perjalanan->milikPengguna($request->user()), 403);

        $perjalanan->load('kota');
        [$masuk, $keluar, $tamu, $galat] = $this->parameter($request, $perjalanan);

        $tempat = $perjalanan->destinasi()->get();

        $daftar = Penginapan::with('tipeKamar')
            ->where('kota_id', $perjalanan->kota_id)
            ->get()
            ->each(function ($p) use ($jarak, $tempat) {
                $p->jarak_rata = $tempat->isEmpty()
                    ? null
                    : $jarak->jarakRataRata((float) $p->latitude, (float) $p->longitude, $tempat);
            })
            ->sort(fn ($a, $b) => [$a->jarak_rata ?? INF, $a->nama] <=> [$b->jarak_rata ?? INF, $b->nama])
            ->values();

        return view('penginapan.index', compact('perjalanan', 'daftar', 'masuk', 'keluar', 'tamu', 'galat', 'tempat'));
    }

    /** Layar 15: detail penginapan dan pilihan kamar. */
    public function show(Request $request, Perjalanan $perjalanan, Penginapan $penginapan, DistanceService $jarak): View
    {
        abort_unless($perjalanan->milikPengguna($request->user()), 403);
        abort_unless($penginapan->kota_id === $perjalanan->kota_id, 404); // AB2

        $perjalanan->load('kota');
        $penginapan->load('kota');

        [$masuk, $keluar, $tamu, $galat] = $this->parameter($request, $perjalanan);
        $malam = (int) round($masuk->diffInDays($keluar, true));

        $kamar = $penginapan->tipeKamar()->orderBy('harga_per_malam')->get();

        $tempat = $perjalanan->destinasi()->get();
        $jarakRata = $tempat->isEmpty()
            ? null
            : $jarak->jarakRataRata((float) $penginapan->latitude, (float) $penginapan->longitude, $tempat);

        $fasilitas = collect(explode(',', (string) $penginapan->fasilitas))
            ->map(fn ($f) => trim($f))
            ->filter()
            ->values();

        return view('penginapan.show', compact(
            'perjalanan', 'penginapan', 'kamar', 'fasilitas',
            'masuk', 'keluar', 'tamu', 'malam', 'galat', 'jarakRata'
        ));
    }

    /** @return array{0: Carbon, 1: Carbon, 2: int, 3: ?string} */
    private function parameter(Request $request, Perjalanan $perjalanan): array
    {
        $masukAwal = $perjalanan->tanggal_mulai->copy()->startOfDay();
        $keluarAwal = $masukAwal->copy()->addDays($perjalanan->jumlah_hari);

        $masuk = $this->tanggal($request->query('tanggal_masuk'), $masukAwal);
        $keluar = $this->tanggal($request->query('tanggal_keluar'), $keluarAwal);

        $galat = null;
        if ($keluar->lte($masuk)) {
            $galat = 'Tanggal keluar harus setelah tanggal masuk.';
            [$masuk, $keluar] = [$masukAwal, $keluarAwal];
        }

        $tamu = max(1, min(20, (int) $request->query('tamu', 1)));

        return [$masuk, $keluar, $tamu, $galat];
    }

    private function tanggal(mixed $nilai, Carbon $awal): Carbon
    {
        try {
            return is_string($nilai) && $nilai !== '' ? Carbon::parse($nilai)->startOfDay() : $awal;
        } catch (\Throwable) {
            return $awal;
        }
    }
}
