@extends('layouts.app')

@section('judul', 'Pengajuan booking saya | TripPlan')

@section('konten')
    @php
        $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.');

        $tab = [
            'semua' => 'Semua',
            'menunggu' => 'Menunggu',
            'dikonfirmasi' => 'Dikonfirmasi',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ];

        $gayaStatus = [
            'menunggu' => 'border-gray-300 bg-white text-gray-700',
            'dikonfirmasi' => 'border-hijau bg-hijau-muda text-hijau font-semibold',
            'ditolak' => 'border-gray-300 bg-gray-50 text-gray-500',
            'dibatalkan' => 'border-gray-200 bg-gray-50 text-gray-400',
        ];

        $kolom = 'md:grid-cols-[90px_1.3fr_1fr_1fr_140px_1.3fr]';
    @endphp

    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Pengajuan booking saya</h1>
        <p class="mt-2 text-sm text-gray-500">Pantau pengajuan penginapan dan kelola booking yang menunggu.</p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first() }}</div>
    @endif

    <section class="mt-6 rounded-2xl bg-white p-6">
        {{-- Filter status --}}
        <div class="flex flex-wrap gap-3">
            @foreach ($tab as $kunci => $label)
                <a href="{{ $kunci === 'semua' ? route('booking.index') : route('booking.index', ['status' => $kunci]) }}"
                    @class([
                        'inline-flex h-10 items-center gap-1.5 rounded-full border px-5 text-xs transition',
                        'border-hijau bg-hijau-muda font-semibold text-hijau' => $status === $kunci,
                        'border-gray-300 bg-white text-gray-600 hover:border-gray-400' =>
                            $status !== $kunci,
                    ])>
                    {{ $label }} {{ $hitung[$kunci] }}
                </a>
            @endforeach
        </div>

        @if ($daftar->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center">
                <p class="text-lg font-bold text-gray-900">
                    {{ $status === 'semua' ? 'Belum ada pengajuan booking' : 'Tidak ada pengajuan berstatus ' . strtolower($tab[$status]) }}
                </p>
                <p class="mt-2 text-sm text-gray-500">Pilih penginapan dari perjalanan Anda untuk mengajukan booking.</p>
                <a href="{{ route('perjalanan.index') }}"
                    class="mt-5 inline-flex h-11 items-center rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                    Buka perjalanan saya
                </a>
            </div>
        @else
            {{-- Kepala tabel --}}
            <div
                class="mt-6 hidden gap-4 rounded-xl bg-krem px-4 py-3 text-xs font-semibold text-gray-500 md:grid {{ $kolom }}">
                <span>ID booking</span><span>Penginapan</span><span>Tanggal menginap</span>
                <span>Perkiraan total</span><span>Status</span><span>Tindakan</span>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach ($daftar as $b)
                    <div class="py-4">
                        <div class="grid items-center gap-2 px-4 text-sm md:gap-4 {{ $kolom }}">
                            <span class="font-bold text-gray-900">{{ $b->kode }}</span>
                            <span class="text-gray-800">{{ $b->penginapan->nama }}</span>
                            <span class="text-xs text-gray-500">{{ $b->rentang_tanggal }}</span>
                            <span class="text-xs text-gray-500">{{ $rupiah($b->estimasi_biaya) }}</span>
                            <span>
                                <span
                                    class="inline-flex h-9 items-center rounded-full border px-4 text-xs {{ $gayaStatus[$b->status] }}">
                                    {{ $b->label_status }}
                                </span>
                            </span>
                            <span class="flex flex-wrap items-center gap-4 text-xs font-semibold">
                                @if ($b->bisaDibatalkan())
                                    <form method="POST" action="{{ route('booking.batalkan', $b) }}"
                                        onsubmit="return confirm('Batalkan pengajuan {{ $b->kode }}?')">
                                        @csrf
                                        <button type="submit" class="text-terakota hover:underline">Batalkan
                                            pengajuan</button>
                                    </form>
                                @endif
                                <button type="button" data-detail="detail-{{ $b->id }}"
                                    class="text-terakota hover:underline">
                                    Lihat detail
                                </button>
                            </span>
                        </div>

                        <div id="detail-{{ $b->id }}"
                            class="mx-4 mt-3 hidden rounded-xl bg-krem px-4 py-4 text-xs text-gray-600">
                            <dl class="grid gap-x-8 gap-y-2 sm:grid-cols-2">
                                <div class="flex justify-between">
                                    <dt>Tipe kamar</dt>
                                    <dd class="font-semibold text-gray-900">{{ $b->tipeKamar->nama_tipe }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt>Jumlah tamu</dt>
                                    <dd class="font-semibold text-gray-900">{{ $b->jumlah_tamu }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt>Jumlah malam</dt>
                                    <dd class="font-semibold text-gray-900">{{ $b->jumlah_malam }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt>Harga per malam</dt>
                                    <dd class="font-semibold text-gray-900">{{ $rupiah($b->tipeKamar->harga_per_malam) }}
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt>Perjalanan</dt>
                                    <dd class="font-semibold text-gray-900">{{ $b->perjalanan->judul ?? '—' }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt>Diajukan</dt>
                                    <dd class="font-semibold text-gray-900">
                                        {{ $b->created_at->translatedFormat('j M Y, H.i') }}</dd>
                                </div>
                                @if ($b->diperbarui_pada)
                                    <div class="flex justify-between">
                                        <dt>Status diperbarui</dt>
                                        <dd class="font-semibold text-gray-900">
                                            {{ $b->diperbarui_pada->translatedFormat('j M Y, H.i') }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <p class="mt-6 rounded-xl bg-hijau-muda px-4 py-4 text-xs text-hijau">
            Booking hanya simulasi. Pembayaran daring tidak tersedia dan konfirmasi tidak dikirim langsung ke penginapan.
        </p>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-detail]').forEach(function(tombol) {
            tombol.addEventListener('click', function() {
                document.getElementById(tombol.dataset.detail).classList.toggle('hidden');
            });
        });
    </script>
@endpush
