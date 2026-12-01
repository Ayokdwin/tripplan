<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kota;
use App\Models\Penginapan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenginapanController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kotaId = $request->integer('kota') ?: null;

        $daftar = Penginapan::query()
            ->with('kota')
            ->withCount('tipeKamar')
            ->withMin('tipeKamar', 'harga_per_malam')
            ->when($q !== '', fn ($w) => $w->where('nama', 'like', "%{$q}%"))
            ->when($kotaId, fn ($w) => $w->where('kota_id', $kotaId))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.penginapan.index', [
            'daftar'     => $daftar,
            'q'          => $q,
            'kotaId'     => $kotaId,
            'daftarKota' => Kota::orderBy('nama_kota')->get(['id', 'nama_kota']),
        ]);
    }

    public function create(): View
    {
        return view('admin.penginapan.form', [
            'penginapan' => new Penginapan(),
            'daftarKota' => Kota::orderBy('nama_kota')->get(['id', 'nama_kota']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($galat = $this->namaKembar($data['tipe_kamar'])) {
            return back()->withInput()->withErrors(['tipe_kamar' => $galat]);
        }

        $kamar = $data['tipe_kamar'];
        unset($data['tipe_kamar']);

        if ($request->hasFile('foto')) {
            $data['foto'] = 'storage/' . $request->file('foto')->store('penginapan', 'public');
        }

        $penginapan = DB::transaction(function () use ($data, $kamar) {
            $p = Penginapan::create($data);
            foreach ($kamar as $k) {
                $p->tipeKamar()->create([
                    'nama_tipe'       => trim($k['nama_tipe']),
                    'harga_per_malam' => (int) $k['harga_per_malam'],
                ]);
            }
            return $p;
        });

        return redirect()->route('admin.penginapan.index')
            ->with('status', "Penginapan {$penginapan->nama} berhasil ditambahkan.");
    }

    public function edit(Penginapan $penginapan): View
    {
        $penginapan->load('tipeKamar');

        return view('admin.penginapan.form', [
            'penginapan' => $penginapan,
            'daftarKota' => Kota::orderBy('nama_kota')->get(['id', 'nama_kota']),
        ]);
    }

    public function update(Request $request, Penginapan $penginapan): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($galat = $this->namaKembar($data['tipe_kamar'])) {
            return back()->withInput()->withErrors(['tipe_kamar' => $galat]);
        }

        $kamar = collect($data['tipe_kamar']);
        unset($data['tipe_kamar']);

        $ada = $penginapan->tipeKamar()->pluck('id');
        $dipertahankan = $kamar->pluck('id')->filter()->map(fn ($i) => (int) $i)->intersect($ada);
        $dihapus = $ada->diff($dipertahankan);

        // Tipe kamar yang sudah dipakai booking tidak boleh dihapus.
        if ($dihapus->isNotEmpty() && Booking::whereIn('tipe_kamar_id', $dihapus)->exists()) {
            return back()->withInput()->withErrors([
                'tipe_kamar' => 'Ada tipe kamar yang sudah dipakai pengajuan booking sehingga tidak dapat dihapus.',
            ]);
        }

        if ($request->hasFile('foto')) {
            $this->hapusBerkas($penginapan->foto);
            $data['foto'] = 'storage/' . $request->file('foto')->store('penginapan', 'public');
        } else {
            unset($data['foto']);
        }

        DB::transaction(function () use ($penginapan, $data, $kamar, $dipertahankan, $dihapus) {
            $penginapan->update($data);

            if ($dihapus->isNotEmpty()) {
                $penginapan->tipeKamar()->whereIn('id', $dihapus)->delete();
            }

            foreach ($kamar as $k) {
                $nilai = [
                    'nama_tipe'       => trim($k['nama_tipe']),
                    'harga_per_malam' => (int) $k['harga_per_malam'],
                ];

                if (! empty($k['id']) && $dipertahankan->contains((int) $k['id'])) {
                    $penginapan->tipeKamar()->where('id', $k['id'])->update($nilai);
                } else {
                    $penginapan->tipeKamar()->create($nilai);
                }
            }
        });

        return redirect()->route('admin.penginapan.index')
            ->with('status', "Data penginapan {$penginapan->nama} diperbarui.");
    }

    public function destroy(Penginapan $penginapan): RedirectResponse
    {
        $nama = $penginapan->nama;

        // Booking yang masih berjalan menghalangi penghapusan.
        $aktif = Booking::where('penginapan_id', $penginapan->id)
            ->whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->count();

        if ($aktif > 0) {
            return redirect()->route('admin.penginapan.index')->withErrors([
                'penginapan' => "Penginapan {$nama} tidak dapat dihapus karena masih memiliki {$aktif} pengajuan booking yang menunggu atau dikonfirmasi.",
            ]);
        }

        try {
            $foto = $penginapan->foto;
            DB::transaction(function () use ($penginapan) {
                $penginapan->tipeKamar()->delete();
                $penginapan->delete();
            });
        } catch (QueryException) {
            return redirect()->route('admin.penginapan.index')->withErrors([
                'penginapan' => "Penginapan {$nama} masih tercatat pada riwayat booking sehingga tidak dapat dihapus.",
            ]);
        }

        $this->hapusBerkas($foto);

        return redirect()->route('admin.penginapan.index')
            ->with('status', "Penginapan {$nama} dihapus.");
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'      => ['required', 'string', 'max:150'],
            'kota_id'   => ['required', 'integer', Rule::exists('kota', 'id')],
            'alamat'    => ['required', 'string', 'max:255'],
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'fasilitas' => ['nullable', 'string', 'max:500'],
            'foto'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'tipe_kamar'                    => ['required', 'array', 'min:1', 'max:10'],
            'tipe_kamar.*.id'               => ['nullable', 'integer'],
            'tipe_kamar.*.nama_tipe'        => ['required', 'string', 'max:80'],
            'tipe_kamar.*.harga_per_malam'  => ['required', 'integer', 'min:1', 'max:100000000'],
        ], [
            'nama.required'      => 'Nama penginapan wajib diisi.',
            'kota_id.required'   => 'Pilih kota penginapan.',
            'alamat.required'    => 'Alamat wajib diisi.',
            'latitude.required'  => 'Latitude wajib diisi.',
            'latitude.numeric'   => 'Latitude harus berupa angka.',
            'latitude.between'   => 'Latitude harus antara -90 dan 90.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric'  => 'Longitude harus berupa angka.',
            'longitude.between'  => 'Longitude harus antara -180 dan 180.',
            'foto.image'         => 'Berkas harus berupa gambar.',
            'foto.mimes'         => 'Format foto harus JPG, PNG, atau WebP.',
            'foto.max'           => 'Ukuran foto maksimal 2 MB.',

            'tipe_kamar.required'                   => 'Tambahkan minimal satu tipe kamar.',
            'tipe_kamar.min'                        => 'Tambahkan minimal satu tipe kamar.',
            'tipe_kamar.max'                        => 'Maksimal 10 tipe kamar.',
            'tipe_kamar.*.nama_tipe.required'       => 'Nama tipe kamar wajib diisi.',
            'tipe_kamar.*.harga_per_malam.required' => 'Harga per malam wajib diisi.',
            'tipe_kamar.*.harga_per_malam.integer'  => 'Harga harus berupa bilangan bulat.',
            'tipe_kamar.*.harga_per_malam.min'      => 'Harga harus lebih dari 0.',
        ]);
    }

    /** Nama tipe kamar dalam satu penginapan tidak boleh kembar. */
    private function namaKembar(array $kamar): ?string
    {
        $nama = collect($kamar)->map(fn ($k) => Str::lower(trim($k['nama_tipe'])));

        return $nama->count() !== $nama->unique()->count()
            ? 'Nama tipe kamar tidak boleh sama dalam satu penginapan.'
            : null;
    }

    private function hapusBerkas(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }
}
