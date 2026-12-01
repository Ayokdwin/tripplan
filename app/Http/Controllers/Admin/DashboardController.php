<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destinasi;
use App\Models\Kota;
use App\Models\Penginapan;
use App\Models\Perjalanan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistik = [
            ['label' => 'Kota',               'nilai' => Kota::count(),       'rute' => 'admin.kota.index'],
            ['label' => 'Destinasi',          'nilai' => Destinasi::count(),  'rute' => 'admin.destinasi.index'],
            ['label' => 'Penginapan',         'nilai' => Penginapan::count(), 'rute' => 'admin.penginapan.index'],
            ['label' => 'Booking menunggu',   'nilai' => Booking::where('status', 'menunggu')->count(),     'rute' => 'admin.booking.index', 'param' => ['status' => 'menunggu'], 'sorot' => true],
            ['label' => 'Booking dikonfirmasi', 'nilai' => Booking::where('status', 'dikonfirmasi')->count(), 'rute' => 'admin.booking.index', 'param' => ['status' => 'dikonfirmasi']],
            ['label' => 'Pengguna terdaftar', 'nilai' => User::where('peran', 'user')->count(), 'rute' => null],
        ];

        // Aktivitas terbaru: pengajuan baru dan perubahan status, yang terakhir di atas.
        $aktivitas = Booking::query()
            ->with(['user', 'penginapan'])
            ->orderByRaw('COALESCE(diperbarui_pada, created_at) DESC')
            ->limit(6)
            ->get();

        // Peringatan kelengkapan data.
        $kotaTanpaDestinasi = Kota::doesntHave('destinasi')->orderBy('nama_kota')->get(['id', 'nama_kota']);
        $kotaTanpaPenginapan = Kota::doesntHave('penginapan')->orderBy('nama_kota')->get(['id', 'nama_kota']);

        $totalPerjalanan = Perjalanan::count();

        return view('admin.dashboard', compact(
            'statistik', 'aktivitas', 'kotaTanpaDestinasi', 'kotaTanpaPenginapan', 'totalPerjalanan'
        ));
    }
}
