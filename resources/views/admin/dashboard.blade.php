@extends('layouts.admin')

@section('judul', 'Ringkasan admin | TripPlan')

@section('konten')
    @php
        $gayaStatus = [
            'menunggu' => 'bg-amber-50 text-amber-800',
            'dikonfirmasi' => 'bg-hijau-muda text-hijau',
            'ditolak' => 'bg-red-50 text-red-700',
            'dibatalkan' => 'bg-gray-100 text-gray-500',
        ];

        $tindakan = [
            ['Tambah destinasi', 'Isi data destinasi baru', 'admin.destinasi.create', 'M12 5v14M5 12h14'],
            [
                'Tambah penginapan',
                'Daftarkan penginapan dan kamarnya',
                'admin.penginapan.create',
                'M3 20V8l9-5 9 5v12M9 20v-6h6v6',
            ],
            ['Impor CSV', 'Tambah destinasi dari berkas', 'admin.impor.index', 'M12 3v12m0 0-4-4m4 4 4-4M4 17v3h16v-3'],
            [
                'Tinjau booking',
                'Proses pengajuan yang menunggu',
                'admin.booking.index',
                'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z',
            ],
        ];

        $adaPeringatan = $kotaTanpaDestinasi->isNotEmpty() || $kotaTanpaPenginapan->isNotEmpty();
    @endphp

    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Ringkasan admin</h1>
        <p class="mt-2 text-sm text-gray-500">Pantau data wisata dan pengajuan booking dalam satu halaman.</p>
    </div>

    {{-- Statistik --}}
    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($statistik as $s)
            @php $url = $s['rute'] && Route::has($s['rute']) ? route($s['rute'], $s['param'] ?? []) : null; @endphp

            <{{ $url ? 'a href=' . $url : 'div' }} @class([
                'block rounded-2xl border bg-white p-6 transition',
                'border-terakota/40' => ($s['sorot'] ?? false) && $s['nilai'] > 0,
                'border-gray-200' => !(($s['sorot'] ?? false) && $s['nilai'] > 0),
                'hover:border-gray-300 hover:shadow-sm' => $url,
            ])>
                <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
                <p @class([
                    'mt-3 text-4xl font-extrabold tracking-tight',
                    'text-terakota' => ($s['sorot'] ?? false) && $s['nilai'] > 0,
                    'text-gray-900' => !(($s['sorot'] ?? false) && $s['nilai'] > 0),
                ])>{{ number_format($s['nilai'], 0, ',', '.') }}</p>
                </{{ $url ? 'a' : 'div' }}>
        @endforeach
    </div>

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[1.4fr_1fr]">
        {{-- Aktivitas terbaru --}}
        <section class="rounded-2xl bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold tracking-tight text-gray-900">Aktivitas terbaru</h2>
                @if (Route::has('admin.booking.index'))
                    <a href="{{ route('admin.booking.index') }}"
                        class="text-xs font-semibold text-terakota hover:underline">Lihat semua</a>
                @endif
            </div>

            @if ($aktivitas->isEmpty())
                <p class="mt-5 rounded-xl bg-krem px-4 py-8 text-center text-sm text-gray-500">Belum ada pengajuan booking.
                </p>
            @else
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($aktivitas as $b)
                        @php $waktu = $b->diperbarui_pada ?? $b->created_at; @endphp
                        <li class="flex items-start justify-between gap-4 py-3.5">
                            <div class="min-w-0">
                                <p class="text-sm text-gray-800">
                                    <span class="font-semibold">{{ $b->user->name ?? 'Pengguna' }}</span>
                                    @if ($b->diperbarui_pada && $b->status !== 'menunggu')
                                        — pengajuan <span class="font-semibold">{{ $b->kode }}</span>
                                        {{ strtolower($b->label_status) }}
                                    @else
                                        mengajukan <span class="font-semibold">{{ $b->kode }}</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 truncate text-xs text-gray-500">
                                    {{ $b->penginapan->nama ?? '-' }} &middot; {{ $b->rentang_tanggal }}
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $gayaStatus[$b->status] ?? '' }}">
                                    {{ $b->label_status }}
                                </span>
                                <p class="mt-1 text-[11px] text-gray-400">{{ $waktu->diffForHumans() }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Kolom kanan --}}
        <div class="space-y-6">
            {{-- Tindakan cepat --}}
            <section class="rounded-2xl bg-white p-6">
                <h2 class="text-lg font-bold tracking-tight text-gray-900">Tindakan cepat</h2>
                <div class="mt-4 space-y-2">
                    @foreach ($tindakan as [$judul, $ket, $rute, $ikon])
                        @if (Route::has($rute))
                            <a href="{{ route($rute) }}"
                                class="flex items-center gap-3 rounded-xl bg-krem px-4 py-3 transition hover:bg-hijau-muda">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-hijau">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="{{ $ikon }}" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-gray-900">{{ $judul }}</span>
                                    <span class="block text-[11px] text-gray-500">{{ $ket }}</span>
                                </span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </section>

            {{-- Kelengkapan data --}}
            <section class="rounded-2xl bg-white p-6">
                <h2 class="text-lg font-bold tracking-tight text-gray-900">Kelengkapan data</h2>

                @if (!$adaPeringatan)
                    <p class="mt-4 rounded-xl bg-hijau-muda px-4 py-3 text-xs font-medium text-hijau">
                        Setiap kota sudah memiliki destinasi dan penginapan.
                    </p>
                @else
                    <div class="mt-4 space-y-3 text-xs">
                        @if ($kotaTanpaDestinasi->isNotEmpty())
                            <div class="rounded-xl bg-amber-50 px-4 py-3 text-amber-900">
                                <p class="font-semibold">Kota tanpa destinasi</p>
                                <p class="mt-1">{{ $kotaTanpaDestinasi->pluck('nama_kota')->join(', ') }}</p>
                                <p class="mt-1 text-amber-700">Pengguna tidak dapat menyusun perjalanan ke kota ini.</p>
                            </div>
                        @endif
                        @if ($kotaTanpaPenginapan->isNotEmpty())
                            <div class="rounded-xl bg-amber-50 px-4 py-3 text-amber-900">
                                <p class="font-semibold">Kota tanpa penginapan</p>
                                <p class="mt-1">{{ $kotaTanpaPenginapan->pluck('nama_kota')->join(', ') }}</p>
                                <p class="mt-1 text-amber-700">Pengguna tidak dapat mengajukan booking di kota ini.</p>
                            </div>
                        @endif
                    </div>
                @endif

                <p class="mt-4 text-[11px] text-gray-400">{{ number_format($totalPerjalanan, 0, ',', '.') }} perjalanan
                    telah dibuat pengguna.</p>
            </section>
        </div>
    </div>
@endsection
