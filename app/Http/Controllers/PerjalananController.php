<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Perjalanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use App\Models\ItineraryItem;
use App\Services\ItineraryService;
use App\Models\Kota;
use Illuminate\Validation\Rule;

class PerjalananController extends Controller
{
    /** AB5: pengguna hanya boleh mengakses perjalanan miliknya. */
    private function pastikanMilik(Perjalanan $perjalanan): void
    {
        abort_unless($perjalanan->user_id === Auth::id(), 403);
    }

    public function tempat(Perjalanan $perjalanan): View
    {
        $this->pastikanMilik($perjalanan);

        $perjalanan->load('kota');

        $tempat = $perjalanan->destinasi()
            ->orderBy('perjalanan_destinasi.urutan')
            ->get();

        $kandidat = Destinasi::where('kota_id', $perjalanan->kota_id)
            ->whereNotIn('id', $tempat->pluck('id'))
            ->orderBy('nama')
            ->get();

        return view('perjalanan.tempat', compact('perjalanan', 'tempat', 'kandidat'));
    }

    public function tambahTempat(Request $request, Perjalanan $perjalanan): RedirectResponse
    {
        $this->pastikanMilik($perjalanan);

        $data = $request->validate([
            'destinasi_id' => ['required', 'integer', 'exists:destinasi,id'],
        ], [
            'destinasi_id.required' => 'Pilih tempat dari daftar yang muncul.',
            'destinasi_id.exists'   => 'Tempat tidak ditemukan.',
        ]);

        $destinasi = Destinasi::findOrFail($data['destinasi_id']);

        // AB2: satu perjalanan hanya untuk satu kota.
        if ($destinasi->kota_id !== $perjalanan->kota_id) {
            return back()->withErrors(['destinasi_id' => 'Tempat ini berada di luar kota tujuan perjalanan.']);
        }

        // R3.5: destinasi yang sama tidak disimpan dua kali.
        if ($perjalanan->destinasi()->where('destinasi.id', $destinasi->id)->exists()) {
            return back()->withErrors(['destinasi_id' => 'Tempat ini sudah ada di daftar.']);
        }

        $urutanBerikutnya = ($perjalanan->destinasi()->max('perjalanan_destinasi.urutan') ?? 0) + 1;
        $perjalanan->destinasi()->attach($destinasi->id, ['urutan' => $urutanBerikutnya]);

        return back()->with('status', $destinasi->nama . ' ditambahkan ke perjalanan.');
    }

    public function ubahUrutan(Request $request, Perjalanan $perjalanan): JsonResponse
    {
        $this->pastikanMilik($perjalanan);

        $data = $request->validate([
            'urutan'   => ['required', 'array'],
            'urutan.*' => ['integer'],
        ]);

        $idSah = $perjalanan->destinasi()->pluck('destinasi.id')->all();

        foreach ($data['urutan'] as $posisi => $id) {
            if (in_array($id, $idSah, true)) {
                $perjalanan->destinasi()->updateExistingPivot($id, ['urutan' => $posisi + 1]);
            }
        }

        return response()->json(['ok' => true]);
    }

    public function hapusTempat(Perjalanan $perjalanan, Destinasi $destinasi): RedirectResponse
    {
        $this->pastikanMilik($perjalanan);

        $perjalanan->destinasi()->detach($destinasi->id);

        // Rapikan nomor urut agar tetap 1..n.
        $perjalanan->destinasi()->orderBy('perjalanan_destinasi.urutan')->pluck('destinasi.id')
            ->each(fn ($id, $i) => $perjalanan->destinasi()->updateExistingPivot($id, ['urutan' => $i + 1]));

        return back()->with('status', $destinasi->nama . ' dihapus dari perjalanan.');
    }

    public function rencana(Perjalanan $perjalanan): View
    {
        $this->pastikanMilik($perjalanan);

        $perjalanan->load(['kota', 'booking']);

        $itinerary = $perjalanan->itinerary()->with('item.destinasi', 'item.itinerary')->first();
        $semua = $itinerary ? $itinerary->item : collect();

        $perHari = $semua->where('terjadwal', true)->groupBy('hari_ke');
        $belumTerjadwal = $semua->where('terjadwal', false)->values();
        $jumlahDestinasi = $perjalanan->destinasi()->count();
        $perjalanan->load('booking.penginapan');

        return view('perjalanan.rencana', compact(
            'perjalanan', 'itinerary', 'perHari', 'belumTerjadwal', 'jumlahDestinasi'
        ));
    }

        public function buatItinerary(Perjalanan $perjalanan, ItineraryService $layanan): RedirectResponse
    {
        $this->pastikanMilik($perjalanan);

        if ($perjalanan->destinasi()->count() === 0) {
            return back()->withErrors(['itinerary' => 'Pilih minimal satu tempat kunjungan terlebih dahulu.']);
        }

        $hasil = $layanan->susun($perjalanan); // ['itinerary' => Itinerary, 'belum' => int]

        $pesan = 'Itinerary berhasil disusun.';
        if ($hasil['belum'] > 0) {
            $pesan .= " {$hasil['belum']} tempat belum terjadwal.";
        }

        return redirect()->route('perjalanan.rencana', $perjalanan)->with('status', $pesan);
    }

    public function simpanItinerary(Perjalanan $perjalanan): RedirectResponse
    {
        $this->pastikanMilik($perjalanan);
        abort_unless($perjalanan->itinerary()->exists(), 404);

        $perjalanan->update(['status' => Perjalanan::STATUS_TERSIMPAN]);

        return back()->with('status', 'Itinerary disimpan.');
    }

    public function pindahItem(Request $request, Perjalanan $perjalanan, ItineraryService $layanan): JsonResponse
    {
        $this->pastikanMilik($perjalanan);

        $data = $request->validate([
            'item_id' => ['required', 'integer'],
            'hari_ke' => ['required', 'integer', 'min:0', 'max:' . $perjalanan->jumlah_hari], // 0 = belum terjadwal
            'posisi'  => ['required', 'integer', 'min:1'],
        ]);

        $item = ItineraryItem::with('itinerary')->findOrFail($data['item_id']);
        abort_unless($item->itinerary->perjalanan_id === $perjalanan->id, 403);

        // R6.6: hitung ulang hari yang terdampak, kembalikan peringatan bila melanggar aturan.
        $peringatan = $layanan->pindah($item, $data['hari_ke'], $data['posisi']);

        if ($peringatan !== []) {
            session()->flash('peringatan', $peringatan);
        }

        return response()->json(['ok' => true]);
    }

    public function hapusItem(Perjalanan $perjalanan, ItineraryItem $item, ItineraryService $layanan): RedirectResponse
    {
        $this->pastikanMilik($perjalanan);
        abort_unless($item->itinerary->perjalanan_id === $perjalanan->id, 403);

        $perjalanan->destinasi()->detach($item->destinasi_id);
        $peringatan = $layanan->hapus($item);

        return back()
            ->with('status', 'Tempat dihapus dari perjalanan.')
            ->with('peringatan', $peringatan ?: null);
    }

    public function ubahCatatan(Request $request, Perjalanan $perjalanan): RedirectResponse
    {
        $this->pastikanMilik($perjalanan);

        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:2000']]);

        $perjalanan->itinerary()->firstOrFail()->update(['catatan' => $data['catatan']]);

        return back()->with('status', 'Catatan disimpan.');
    }

    public function preferensi(Request $request): View
    {
        $kota = Kota::withCount('destinasi as jumlah_destinasi')->orderBy('nama_kota')->get();
        $tersedia = $kota->where('jumlah_destinasi', '>', 0);

        // Nilai awal berasal dari formulir beranda (?kota=&tanggal_mulai=&durasi=).
        $kotaId = (int) $request->query('kota');
        if (! $tersedia->contains('id', $kotaId)) {
            $kotaId = $tersedia->first()->id ?? 0;
        }

        $hari = (int) $request->query('durasi', 3);
        if ($hari < Perjalanan::MIN_HARI || $hari > Perjalanan::MAKS_HARI) {
            $hari = 3;
        }

        $tanggal = $request->query('tanggal_mulai');
        $tanggal = (is_string($tanggal) && strtotime($tanggal) !== false) ? date('Y-m-d', strtotime($tanggal)) : null;

        $awal = [
            'kota_id'       => $kotaId,
            'tanggal_mulai' => $tanggal,
            'jumlah_hari'   => $hari,
        ];

        return view('perjalanan.preferensi', compact('kota', 'awal'));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kota_id'           => ['required', 'integer', Rule::exists('kota', 'id')],
            'tanggal_mulai'     => ['required', 'date', 'after_or_equal:today'],
            'jumlah_hari'       => ['required', 'integer', 'between:' . Perjalanan::MIN_HARI . ',' . Perjalanan::MAKS_HARI],
            'batas_harga_tiket' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'minat'             => ['nullable', 'array'],
            'minat.*'           => ['string', Rule::in(array_keys(config('minat')))],
        ], [
            'kota_id.required'              => 'Pilih kota tujuan.',
            'kota_id.exists'                => 'Kota tidak ditemukan.',
            'tanggal_mulai.required'        => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date'            => 'Format tanggal tidak valid.',
            'tanggal_mulai.after_or_equal'  => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'jumlah_hari.required'          => 'Durasi wajib dipilih.',
            'jumlah_hari.between'           => 'Durasi harus 1 sampai 7 hari.',
            'batas_harga_tiket.integer'     => 'Harga tiket harus berupa angka.',
            'batas_harga_tiket.min'         => 'Harga tiket tidak boleh negatif.',
            'minat.*.in'                    => 'Pilihan minat tidak dikenal.',
        ]);

        $kota = Kota::findOrFail($data['kota_id']);

        if (! $kota->destinasi()->exists()) {
            return back()->withInput()->withErrors(['kota_id' => 'Kota ini belum memiliki destinasi.']);
        }

        $perjalanan = Perjalanan::create([
            'user_id'           => $request->user()->id,
            'kota_id'           => $kota->id,
            'judul'             => 'Perjalanan ke ' . $kota->nama_kota,
            'tanggal_mulai'     => $data['tanggal_mulai'],
            'jumlah_hari'       => $data['jumlah_hari'],
            'batas_harga_tiket' => $data['batas_harga_tiket'] ?? null,
            'minat'             => $data['minat'] ?? [],
            'status'            => Perjalanan::STATUS_DRAFT,
        ]);

        $tujuan = Route::has('perjalanan.rekomendasi')
            ? route('perjalanan.rekomendasi', $perjalanan)
            : route('perjalanan.tempat', $perjalanan);

        return redirect($tujuan)->with('status', 'Preferensi disimpan.');
    }

    public function rekomendasi(Request $request, Perjalanan $perjalanan): View
    {
        $this->pastikanMilik($perjalanan);

        $perjalanan->load('kota');

        // Minat yang dipilih di layar 13 menjadi chip penyaring.
        $minatPerjalanan = $perjalanan->minat ?? [];
        $minatAktif = $request->query('minat');
        if (! in_array($minatAktif, $minatPerjalanan, true)) {
            $minatAktif = null; // "Semua pilihan"
        }

        $urut = in_array($request->query('urut'), ['rating', 'harga', 'nama'], true)
            ? $request->query('urut')
            : 'rating';

        $abaikanHarga = $request->boolean('tanpa_harga');

        // Minat -> daftar kategori destinasi (config/minat.php).
        $daftarMinat = $minatAktif ? [$minatAktif] : $minatPerjalanan;
        $kategori = collect($daftarMinat)
            ->flatMap(fn ($m) => config("minat.$m", []))
            ->unique()
            ->values()
            ->all();

        $query = Destinasi::query()
            ->diKota($perjalanan->kota_id)
            ->lengkap()                                              // RNF akurasi
            ->kategori($kategori)                                    // kosong = semua kategori
            ->maksHarga($abaikanHarga ? null : $perjalanan->batas_harga_tiket);

        match ($urut) {
            'harga' => $query->orderBy('harga_tiket')->orderByDesc('rating'),
            'nama'  => $query->orderBy('nama'),
            default => $query->urutRating(),                         // R3.2
        };

        $rekomendasi = $query->get();
        $terpilih = $perjalanan->destinasi()->pluck('destinasi.id')->all();

        return view('perjalanan.rekomendasi', compact(
            'perjalanan', 'rekomendasi', 'terpilih',
            'minatPerjalanan', 'minatAktif', 'urut', 'abaikanHarga'
        ));
    }

    public function index(Request $request): View
    {
        $semua = Perjalanan::where('user_id', $request->user()->id)
            ->with(['kota', 'destinasi'])
            ->withCount('destinasi')
            ->withExists('itinerary')
            ->latest()
            ->get();

        $status = in_array($request->query('status'), ['tersimpan', 'draft'], true)
            ? $request->query('status')
            : 'semua';

        $hitung = [
            'semua'     => $semua->count(),
            'tersimpan' => $semua->where('status', Perjalanan::STATUS_TERSIMPAN)->count(),
            'draft'     => $semua->where('status', Perjalanan::STATUS_DRAFT)->count(),
        ];

        $daftar = $status === 'semua' ? $semua : $semua->where('status', $status)->values();

        return view('perjalanan.index', compact('daftar', 'hitung', 'status'));
    }

    public function ubahJudul(Request $request, Perjalanan $perjalanan): RedirectResponse
    {
        $this->pastikanMilik($perjalanan);

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
        ], [
            'judul.required' => 'Judul tidak boleh kosong.',
            'judul.max'      => 'Judul maksimal 100 karakter.',
        ]);

        $perjalanan->update($data);

        return back()->with('status', 'Judul perjalanan diperbarui.');
    }

    public function hapus(Perjalanan $perjalanan): RedirectResponse
    {
        $this->pastikanMilik($perjalanan);

        $judul = $perjalanan->judul;
        $perjalanan->delete(); // itinerary dan daftar tempat ikut terhapus (cascade)

        return redirect()->route('perjalanan.index')->with('status', "Perjalanan \"{$judul}\" dihapus.");
    }
}
