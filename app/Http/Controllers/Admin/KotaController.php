<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kota;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KotaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $daftar = Kota::query()
            ->withCount(['destinasi as jumlah_destinasi', 'penginapan as jumlah_penginapan'])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama_kota', 'like', "%{$q}%")
                  ->orWhere('provinsi', 'like', "%{$q}%");
            }))
            ->orderBy('nama_kota')
            ->paginate(10)
            ->withQueryString();

        return view('kota.index', compact('daftar', 'q'));
    }

    public function create(): View
    {
        return view('kota.form', ['kota' => new Kota()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = 'storage/' . $request->file('gambar')->store('kota', 'public');
        }

        $kota = Kota::create($data);

        return redirect()->route('admin.kota.index')
            ->with('status', "Kota {$kota->nama_kota} berhasil ditambahkan.");
    }

    public function edit(Kota $kota): View
    {
        return view('kota.form', compact('kota'));
    }

    public function update(Request $request, Kota $kota): RedirectResponse
    {
        $data = $this->validasi($request, $kota);

        if ($request->hasFile('gambar')) {
            $this->hapusBerkas($kota->gambar);
            $data['gambar'] = 'storage/' . $request->file('gambar')->store('kota', 'public');
        } else {
            unset($data['gambar']); // pertahankan gambar lama
        }

        $kota->update($data);

        return redirect()->route('admin.kota.index')
            ->with('status', "Data kota {$kota->nama_kota} diperbarui.");
    }

    /** R8.1: tolak bila kota masih memiliki destinasi atau penginapan. */
    public function destroy(Kota $kota): RedirectResponse
    {
        if (! $kota->bisaDihapus()) {
            $d = $kota->destinasi()->count();
            $p = $kota->penginapan()->count();

            return redirect()->route('admin.kota.index')->withErrors([
                'kota' => "Kota {$kota->nama_kota} tidak dapat dihapus karena masih memiliki {$d} destinasi dan {$p} penginapan. Hapus atau pindahkan datanya terlebih dahulu.",
            ]);
        }

        try {
            $nama = $kota->nama_kota;
            $gambar = $kota->gambar;
            $kota->delete();
            $this->hapusBerkas($gambar);
        } catch (QueryException) {
            // Pengaman terakhir bila masih ada keterkaitan data (mis. perjalanan pengguna).
            return redirect()->route('admin.kota.index')->withErrors([
                'kota' => "Kota {$kota->nama_kota} masih dipakai oleh data lain sehingga tidak dapat dihapus.",
            ]);
        }

        return redirect()->route('admin.kota.index')
            ->with('status', "Kota {$nama} dihapus.");
    }

    private function validasi(Request $request, ?Kota $kota = null): array
    {
        return $request->validate([
            'nama_kota' => ['required', 'string', 'max:100', Rule::unique('kota', 'nama_kota')->ignore($kota?->id)],
            'provinsi'  => ['required', 'string', 'max:100'],
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_kota.required' => 'Nama kota wajib diisi.',
            'nama_kota.unique'   => 'Nama kota sudah terdaftar.',
            'provinsi.required'  => 'Provinsi wajib diisi.',
            'latitude.required'  => 'Latitude wajib diisi.',
            'latitude.numeric'   => 'Latitude harus berupa angka.',
            'latitude.between'   => 'Latitude harus antara -90 dan 90.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric'  => 'Longitude harus berupa angka.',
            'longitude.between'  => 'Longitude harus antara -180 dan 180.',
            'gambar.image'       => 'Berkas harus berupa gambar.',
            'gambar.mimes'       => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max'         => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    /** Hanya menghapus berkas hasil unggahan, bukan gambar bawaan di public/images. */
    private function hapusBerkas(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }
}
