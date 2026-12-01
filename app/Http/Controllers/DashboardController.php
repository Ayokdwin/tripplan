<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Perjalanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $perjalanan = Perjalanan::where('user_id', $user->id)
            ->with(['kota', 'destinasi'])
            ->withCount('destinasi')
            ->withExists('itinerary')
            ->latest()
            ->get();

        $terbaru = $perjalanan->take(2);
        $kotaAcuan = $perjalanan->first()?->kota;

        $rekomendasi = Destinasi::with('kota')
            ->lengkap()
            ->when($kotaAcuan, fn ($q) => $q->diKota($kotaAcuan->id))
            ->urutRating()
            ->limit(4)
            ->get();

        $jam = now()->hour;
        $salam = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default   => 'Selamat malam',
        };

        $namaDepan = Str::before($user->name, ' ');

        return view('dashboard', compact('perjalanan', 'terbaru', 'kotaAcuan', 'rekomendasi', 'salam', 'namaDepan'));
    }
}
