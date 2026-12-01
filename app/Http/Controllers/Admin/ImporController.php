<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DestinasiImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImporController extends Controller
{
    public function index(): View
    {
        return view('admin.impor.index', [
            'kolom'  => DestinasiImportService::KOLOM,
            'maks'   => DestinasiImportService::MAKS_BARIS,
            'hasil'  => session('hasil_impor'),
            'berkas' => session('nama_berkas'),
        ]);
    }

    public function store(Request $request, DestinasiImportService $layanan): RedirectResponse
    {
        $request->validate([
            'berkas' => ['required', 'file', 'extensions:csv,txt', 'max:2048'],
        ], [
            'berkas.required'   => 'Pilih berkas CSV terlebih dahulu.',
            'berkas.file'       => 'Berkas tidak valid.',
            'berkas.extensions' => 'Berkas harus berformat .csv.',
            'berkas.max'        => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $berkas = $request->file('berkas');

        try {
            $hasil = $layanan->impor($berkas->getRealPath());
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['berkas' => $e->getMessage()]);
        }

        return redirect()->route('admin.impor.index')
            ->with('hasil_impor', $hasil)
            ->with('nama_berkas', $berkas->getClientOriginalName());
    }

    /** Berkas contoh yang bisa langsung dibuka di Excel. */
    public function contoh(): StreamedResponse
    {
        $baris = [
            DestinasiImportService::KOLOM,
            ['Candi Ratu Boko', 'Yogyakarta', 'Sejarah', '-7.7700', '110.4890', '40000', '08:00-17:00', '90', '4.5'],
            ['Pantai Parangtritis', 'Yogyakarta', 'Alam', '-8.0250', '110.3290', '10000', '00:00-23:59', '120', '4.3'],
        ];

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($baris as $b) {
                fputcsv($out, $b);
            }
            fclose($out);
        }, 'contoh-impor-destinasi.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
