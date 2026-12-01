<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Penginapan;
use App\Models\Perjalanan;
use App\Models\TipeKamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /** Layar 23: pengajuan booking saya. */
    public function index(Request $request): View
    {
        $semua = Booking::where('user_id', $request->user()->id)
            ->with(['penginapan', 'tipeKamar', 'perjalanan'])
            ->latest()
            ->get();

        $status = in_array($request->query('status'), Booking::STATUS, true)
            ? $request->query('status')
            : 'semua';

        $hitung = ['semua' => $semua->count()];
        foreach (Booking::STATUS as $s) {
            $hitung[$s] = $semua->where('status', $s)->count();
        }

        $daftar = $status === 'semua' ? $semua : $semua->where('status', $status)->values();

        return view('booking.index', compact('daftar', 'hitung', 'status'));
    }

    /** Layar 15: tombol "Ajukan booking" (simulasi, R5.2–R5.3). */
    public function simpan(Request $request, Perjalanan $perjalanan): RedirectResponse
    {
        abort_unless($perjalanan->milikPengguna($request->user()), 403);

        $data = $request->validate([
            'penginapan_id'  => ['required', 'integer', 'exists:penginapan,id'],
            'tipe_kamar_id'  => ['required', 'integer', 'exists:tipe_kamar,id'],
            'tanggal_masuk'  => ['required', 'date', 'after_or_equal:today'],
            'tanggal_keluar' => ['required', 'date', 'after:tanggal_masuk'],
            'jumlah_tamu'    => ['required', 'integer', 'between:1,20'],
        ], [
            'tipe_kamar_id.required'       => 'Pilih tipe kamar terlebih dahulu.',
            'tanggal_masuk.required'       => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.after_or_equal' => 'Tanggal masuk tidak boleh sebelum hari ini.',
            'tanggal_keluar.required'      => 'Tanggal keluar wajib diisi.',
            'tanggal_keluar.after'         => 'Tanggal keluar harus setelah tanggal masuk.',
            'jumlah_tamu.between'          => 'Jumlah tamu harus 1 sampai 20.',
        ]);

        $penginapan = Penginapan::findOrFail($data['penginapan_id']);

        // AB2: penginapan harus berada di kota tujuan perjalanan.
        if ($penginapan->kota_id !== $perjalanan->kota_id) {
            return back()->withInput()->withErrors(['penginapan_id' => 'Penginapan berada di luar kota tujuan perjalanan.']);
        }

        $tipe = TipeKamar::where('id', $data['tipe_kamar_id'])
            ->where('penginapan_id', $penginapan->id)
            ->first();

        if (! $tipe) {
            return back()->withInput()->withErrors(['tipe_kamar_id' => 'Tipe kamar tidak sesuai dengan penginapan.']);
        }

        // Cegah pengajuan ganda yang identik dan masih menunggu.
        $kembar = Booking::where('user_id', $request->user()->id)
            ->where('perjalanan_id', $perjalanan->id)
            ->where('tipe_kamar_id', $tipe->id)
            ->whereDate('tanggal_masuk', $data['tanggal_masuk'])
            ->whereDate('tanggal_keluar', $data['tanggal_keluar'])
            ->where('status', Booking::STATUS_MENUNGGU)
            ->exists();

        if ($kembar) {
            return back()->withInput()->withErrors(['tipe_kamar_id' => 'Pengajuan yang sama masih menunggu.']);
        }

        $booking = Booking::create([
            'user_id'        => $request->user()->id,
            'perjalanan_id'  => $perjalanan->id,
            'penginapan_id'  => $penginapan->id,
            'tipe_kamar_id'  => $tipe->id,
            'tanggal_masuk'  => $data['tanggal_masuk'],
            'tanggal_keluar' => $data['tanggal_keluar'],
            'jumlah_tamu'    => $data['jumlah_tamu'],
            // Dihitung di server, bukan dari nilai yang dikirim peramban (R5.1).
            'estimasi_biaya' => Booking::hitungEstimasi($tipe->harga_per_malam, $data['tanggal_masuk'], $data['tanggal_keluar']),
            'status'         => Booking::STATUS_MENUNGGU,
        ]);

        return redirect()->route('booking.index')
            ->with('status', "Pengajuan {$booking->kode} dikirim dengan status menunggu. Booking ini hanya simulasi.");
    }

    /** AB4: pengguna hanya dapat membatalkan pengajuan yang masih menunggu. */
    public function batalkan(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403); // AB5

        if (! $booking->bisaDibatalkan()) {
            return back()->withErrors(['booking' => 'Hanya pengajuan yang masih menunggu yang dapat dibatalkan.']);
        }

        $booking->update([
            'status' => Booking::STATUS_DIBATALKAN,
            'diperbarui_pada' => now(),
        ]);

        return back()->with('status', "Pengajuan {$booking->kode} dibatalkan.");
    }
}
