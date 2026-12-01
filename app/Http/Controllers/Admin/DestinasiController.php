<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use App\Models\Kota;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DestinasiController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kotaId = $request->integer('kota') ?: null;
        $kategori = trim((string) $request->query('kategori', ''));

        $daftar = Destinasi::query()
            ->with('kota')
            ->when($q !== '', fn ($w) => $w->where('nama', 'like', "%{$q}%"))
            ->when($kotaId, fn ($w) => $w->where('kota_id', $kotaId))
            ->when($kategori !== '', fn ($w) => $w->where('kategori', $kategori))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        // Berapa perjalanan pengguna yang memakai tiap destinasi di halaman ini.
        $dipakai = DB::table('perjalanan_destinasi')
            ->select('destinasi_id', DB::raw('COUNT(*) as n'))
            ->whereIn('destinasi_id', $daftar->pluck('id'))
            ->groupBy('destinasi_id')
            ->pluck('n', 'destinasi_id');

        return view('admin.destinasi.index', [
            'daftar'       => $daftar,
            'dipakai'      => $dipakai,
            'q'            => $q,
            'kotaId'       => $kotaId,
            'kategori'     => $kategori,
            'daftarKota'   => Kota::orderBy('nama_kota')->get(['id', 'nama_kota']),
            'daftarKategori' => $this->daftarKategori(),
        ]);
    }

    public function create(): View
    {
        return view('admin.destinasi.form', [
            'destinasi'      => new Destinasi(),
            'daftarKota'     => Kota::orderBy('nama_kota')->get(['id', 'nama_kota']),
            'daftarKategori' => $this->daftarKategori(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) { // OPSIONAL
            $data['gambar'] = 'storage/' . $request->file('gambar')->store('destinasi', 'public');
        }

        $destinasi = Destinasi::create($data);

        return redirect()->route('destinasi.index')
            ->with('status', "Destinasi {$destinasi->nama} berhasil ditambahkan.");
    }

    public function edit(Destinasi $destinasi): View
    {
        return view('admin.destinasi.form', [
            'destinasi'      => $destinasi,
            'daftarKota'     => Kota::orderBy('nama_kota')->get(['id', 'nama_kota']),
            'daftarKategori' => $this->daftarKategori(),
        ]);
    }

    public function update(Request $request, Destinasi $destinasi): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) { // OPSIONAL
            $this->hapusBerkas($destinasi->gambar);
            $data['gambar'] = 'storage/' . $request->file('gambar')->store('destinasi', 'public');
        } else {
            unset($data['gambar']); // pertahankan gambar lama
        }

        $destinasi->update($data);

        return redirect()->route('destinasi.index')
            ->with('status', "Data destinasi {$destinasi->nama} diperbarui.");
    }

    public function destroy(Destinasi $destinasi): RedirectResponse
    {
        $nama = $destinasi->nama;
        $gambar = $destinasi->gambar;

        try {
            $destinasi->delete();
        } catch (QueryException) {
            return redirect()->route('destinasi.index')->withErrors([
                'destinasi' => "Destinasi {$nama} masih dipakai oleh data lain sehingga tidak dapat dihapus.",
            ]);
        }

        $this->hapusBerkas($gambar);

        return redirect()->route('destinasi.index')
            ->with('status', "Destinasi {$nama} dihapus.");
    }

    /** RNF akurasi: semua kolom yang dipakai algoritma wajib diisi. */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'             => ['required', 'string', 'max:150'],
            'kota_id'          => ['required', 'integer', Rule::exists('kota', 'id')],
            'kategori'         => ['required', 'string', 'max:50'],
            'deskripsi'        => ['nullable', 'string', 'max:2000'], // OPSIONAL
            'latitude'         => ['required', 'numeric', 'between:-90,90'],
            'longitude'        => ['required', 'numeric', 'between:-180,180'],
            'harga_tiket'      => ['required', 'integer', 'min:0', 'max:100000000'],
            'jam_buka'         => ['required', 'date_format:H:i'],
            'jam_tutup'        => ['required', 'date_format:H:i', 'after:jam_buka'],
            'durasi_kunjungan' => ['required', 'integer', 'between:5,720'],
            'rating'           => ['required', 'numeric', 'between:0,5'],
            'gambar'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // OPSIONAL
        ], [
            'nama.required'             => 'Nama destinasi wajib diisi.',
            'kota_id.required'          => 'Pilih kota destinasi.',
            'kota_id.exists'            => 'Kota yang dipilih tidak valid.',
            'kategori.required'         => 'Kategori wajib diisi.',
            'latitude.required'         => 'Latitude wajib diisi.',
            'latitude.numeric'          => 'Latitude harus berupa angka.',
            'latitude.between'          => 'Latitude harus antara -90 dan 90.',
            'longitude.required'        => 'Longitude wajib diisi.',
            'longitude.numeric'         => 'Longitude harus berupa angka.',
            'longitude.between'         => 'Longitude harus antara -180 dan 180.',
            'harga_tiket.required'      => 'Harga tiket wajib diisi (isi 0 bila gratis).',
            'harga_tiket.integer'       => 'Harga tiket harus berupa bilangan bulat.',
            'harga_tiket.min'           => 'Harga tiket tidak boleh negatif.',
            'jam_buka.required'         => 'Jam buka wajib diisi.',
            'jam_buka.date_format'      => 'Format jam buka harus JJ:MM.',
            'jam_tutup.required'        => 'Jam tutup wajib diisi.',
            'jam_tutup.date_format'     => 'Format jam tutup harus JJ:MM.',
            'jam_tutup.after'           => 'Jam tutup harus setelah jam buka.',
            'durasi_kunjungan.required' => 'Durasi kunjungan wajib diisi.',
            'durasi_kunjungan.between'  => 'Durasi kunjungan harus 5 sampai 720 menit.',
            'rating.required'           => 'Rating wajib diisi.',
            'rating.between'            => 'Rating harus antara 0 dan 5.',
            'gambar.image'              => 'Berkas harus berupa gambar.',
            'gambar.mimes'              => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max'                => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function daftarKategori()
    {
        return Destinasi::query()->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
    }

    private function hapusBerkas(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }
}
