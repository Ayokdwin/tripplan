@extends('layouts.admin')

@section('judul', 'Pengajuan booking | TripPlan')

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
            'menunggu' => 'border-amber-300 bg-amber-50 text-amber-800',
            'dikonfirmasi' => 'border-hijau bg-hijau-muda text-hijau font-semibold',
            'ditolak' => 'border-red-200 bg-red-50 text-red-700',
            'dibatalkan' => 'border-gray-200 bg-gray-50 text-gray-400',
        ];

        $pilihan = ['menunggu' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi', 'ditolak' => 'Ditolak'];
        $kolom = 'md:grid-cols-[80px_1.3fr_1.4fr_1fr_1fr_130px_200px]';
    @endphp

    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Pengajuan booking</h1>
        <p class="mt-2 text-sm text-gray-500">Tinjau pengajuan penginapan dari pengguna dan ubah statusnya.</p>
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
                <a href="{{ route('admin.booking.index', array_filter(['status' => $kunci === 'semua' ? null : $kunci, 'q' => $q ?: null])) }}"
                    @class([
                        'inline-flex h-10 items-center gap-1.5 rounded-full border px-5 text-xs transition',
                        'border-hijau bg-hijau-muda font-semibold text-hijau' => $status === $kunci,
                        'border-gray-300 bg-white text-gray-600 hover:border-gray-400' =>
                            $status !== $kunci,
                    ])>
                    {{ $label }} {{ $jumlah[$kunci] }}
                </a>
            @endforeach
        </div>

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('admin.booking.index') }}" class="mt-4 flex flex-wrap gap-3">
            @if ($status !== 'semua')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="search" name="q" value="{{ $q }}"
                placeholder="Cari kode, pengguna, email, atau penginapan"
                class="h-11 min-w-[260px] flex-1 rounded-xl border border-gray-200 px-4 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20 sm:max-w-md">
            <button type="submit"
                class="h-11 rounded-xl border border-gray-200 px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cari</button>
            @if ($q !== '')
                <a href="{{ route('admin.booking.index', array_filter(['status' => $status === 'semua' ? null : $status])) }}"
                    class="flex h-11 items-center px-2 text-sm font-semibold text-terakota hover:underline">Reset</a>
            @endif
        </form>

        @if ($daftar->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center">
                <p class="text-lg font-bold text-gray-900">Tidak ada pengajuan</p>
                <p class="mt-2 text-sm text-gray-500">Ubah filter status atau kata kunci pencarian.</p>
            </div>
        @else
            <div
                class="mt-6 hidden gap-4 rounded-xl bg-krem px-4 py-3 text-xs font-semibold text-gray-500 md:grid {{ $kolom }}">
                <span>ID</span><span>Pengguna</span><span>Penginapan</span><span>Tanggal menginap</span>
                <span>Perkiraan total</span><span>Status</span><span>Ubah status</span>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach ($daftar as $b)
                    <div class="grid items-center gap-2 px-4 py-4 text-sm md:gap-4 {{ $kolom }}">
                        <span class="font-bold text-gray-900">{{ $b->kode }}</span>

                        <span class="min-w-0">
                            <span class="block font-semibold text-gray-800">{{ $b->user->name ?? '-' }}</span>
                            <span class="block truncate text-[11px] text-gray-400">{{ $b->user->email ?? '' }}</span>
                        </span>

                        <span class="min-w-0">
                            <span class="block text-gray-800">{{ $b->penginapan->nama ?? '-' }}</span>
                            <span class="block text-[11px] text-gray-400">
                                {{ $b->tipeKamar->nama_tipe ?? '-' }} &middot; {{ $b->jumlah_tamu }} tamu
                            </span>
                        </span>

                        <span class="text-xs text-gray-500">
                            {{ $b->rentang_tanggal }}
                            <span class="block text-[11px] text-gray-400">{{ $b->jumlah_malam }} malam</span>
                        </span>

                        <span class="text-xs text-gray-500">{{ $rupiah($b->estimasi_biaya) }}</span>

                        <span>
                            <span
                                class="inline-flex h-9 items-center rounded-full border px-4 text-xs {{ $gayaStatus[$b->status] ?? '' }}">
                                {{ $b->label_status }}
                            </span>
                        </span>

                        <span>
                            @if ($b->status === 'dibatalkan')
                                <span class="text-[11px] text-gray-400">Dibatalkan pengguna</span>
                            @else
                                <form method="POST" action="{{ route('admin.booking.status', $b) }}" class="flex gap-2"
                                    data-kode="{{ $b->kode }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" aria-label="Status {{ $b->kode }}"
                                        class="h-10 min-w-0 flex-1 rounded-xl border border-gray-200 bg-white px-2 text-xs focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                                        @foreach ($pilihan as $nilai => $label)
                                            <option value="{{ $nilai }}" @selected($b->status === $nilai)>
                                                {{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit"
                                        class="h-10 rounded-xl bg-hijau px-4 text-xs font-semibold text-white hover:opacity-90">Simpan</button>
                                </form>
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">{{ $daftar->links() }}</div>
        @endif

        <p class="mt-6 rounded-xl bg-hijau-muda px-4 py-4 text-xs text-hijau">
            Booking hanya simulasi dan tidak terhubung ke penginapan. Pengajuan yang sudah dibatalkan pengguna tidak dapat
            diubah.
        </p>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('form[data-kode]').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const pilih = form.querySelector('select');
                const teks = pilih.options[pilih.selectedIndex].text;
                if (!confirm('Ubah status ' + form.dataset.kode + ' menjadi "' + teks + '"?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endpush
