<?php

namespace App\Http\Controllers;

use App\Models\Kota;

class BerandaController extends Controller
{
    public function index()
    {
        $kota = Kota::withCount('destinasi as jumlah_destinasi')
            ->orderBy('nama_kota')
            ->get();

        return view('beranda', compact('kota'));
    }
}
