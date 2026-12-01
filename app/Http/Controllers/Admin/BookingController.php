<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /** Status yang boleh dipilih admin. "dibatalkan" hanya dapat dibuat oleh pengguna (AB4). */
    public const STATUS_ADMIN = ['menunggu', 'dikonfirmasi', 'ditolak'];

    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ['menunggu', 'dikonfirmasi', 'ditolak', 'dibatalkan'], true)
            ? $request->query('status')
            : 'semua';
        $q = trim((string) $request->query('q', ''));

        $daftar = Booking::query()
            ->with(['user', 'penginapan', 'tipeKamar'])
            ->when($status !== 'semua', fn ($w) => $w->where('status', $status))
            ->when($q !== '', function ($w) use ($q) {
                $w->where(function ($s) use ($q) {
                    $s->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                      ->orWhereHas('penginapan', fn ($p) => $p->where('nama', 'like', "%{$q}%"));

                    // Pencarian kode: "BK-012" atau "12"
                    if (preg_match('/^(?:bk-?)?(\d+)$/i', $q, $m)) {
                        $s->orWhere('id', (int) $m[1]);
                    }
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $hitung = Booking::query()
            ->selectRaw('status, COUNT(*) as n')
            ->groupBy('status')
            ->pluck('n', 'status');

        $jumlah = ['semua' => $hitung->sum()];
        foreach (['menunggu', 'dikonfirmasi', 'ditolak', 'dibatalkan'] as $s) {
            $jumlah[$s] = (int) ($hitung[$s] ?? 0);
        }

        return view('admin.booking.index', [
            'daftar' => $daftar,
            'status' => $status,
            'q'      => $q,
            'jumlah' => $jumlah,
        ]);
    }

    /** AB4: status diubah admin, kecuali pengajuan yang sudah dibatalkan pengguna. */
    public function ubahStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUS_ADMIN)],
        ], [
            'status.required' => 'Pilih status terlebih dahulu.',
            'status.in'       => 'Status tidak valid.',
        ]);

        if ($booking->status === 'dibatalkan') {
            return back()->withErrors([
                'booking' => "Pengajuan {$booking->kode} sudah dibatalkan pengguna dan statusnya tidak dapat diubah.",
            ]);
        }

        if ($booking->status === $data['status']) {
            return back()->with('status', "Status {$booking->kode} tidak berubah.");
        }

        $booking->update([
            'status'          => $data['status'],
            'diperbarui_pada' => now(),
        ]);

        return back()->with('status', "Status {$booking->kode} diubah menjadi {$booking->label_status}.");
    }
}
