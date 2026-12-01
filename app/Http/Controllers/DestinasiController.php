<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Perjalanan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinasiController extends Controller
{
    /** Layar 05: jelajahi destinasi. */
    public function index(Request $request): View
    {
        $kategoriTersedia = Destinasi::query()->distinct()->orderBy('kategori')->pluck('kategori');

        $q = trim((string) $request->query('q'));
        $kategori = $kategoriTersedia->contains($request->query('kategori'))
            ? $request->query('kategori')
            : null;
        $urut = in_array($request->query('urut'), ['rekomendasi', 'harga', 'nama'], true)
            ? $request->query('urut')
            : 'rekomendasi';

        $query = Destinasi::with('kota')->lengkap();

        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(function ($w) use ($like) {
                $w->where('nama', 'like', $like)
                  ->orWhereHas('kota', fn ($k) => $k
                      ->where('nama_kota', 'like', $like)
                      ->orWhere('provinsi', 'like', $like));
            });
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        match ($urut) {
            'harga' => $query->orderBy('harga_tiket')->orderByDesc('rating'),
            'nama'  => $query->orderBy('nama'),
            default => $query->urutRating(),
        };

        $destinasi = $query->paginate(8)->withQueryString();
        $adaFilter = $q !== '' || $kategori !== null;

        return view('destinasi.index', compact(
            'destinasi', 'kategoriTersedia', 'q', 'kategori', 'urut', 'adaFilter'
        ));
    }

    /** Layar 06: detail destinasi. */
    public function show(Request $request, Destinasi $destinasi): View
    {
        $destinasi->load('kota');

        // Perjalanan milik pengguna di kota yang sama (untuk tombol "Tambah ke perjalanan").
        $perjalananKota = collect();
        if ($request->user()) {
            $perjalananKota = Perjalanan::where('user_id', $request->user()->id)
                ->where('kota_id', $destinasi->kota_id)
                ->withExists(['destinasi as sudah' => fn ($q) => $q->where('destinasi.id', $destinasi->id)])
                ->orderByDesc('created_at')
                ->get();
        }

        return view('destinasi.show', compact('destinasi', 'perjalananKota'));
    }
}
