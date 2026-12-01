@extends('layouts.app')

@section('judul', $destinasi->nama . ' | TripPlan')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('konten')
    @php
        $d = $destinasi;
        $rupiah = fn($n) => $n > 0 ? 'Rp' . number_format($n, 0, ',', '.') : 'Gratis';
        $jam = fn($t) => str_replace(':', '.', substr($t, 0, 5));

        $j = intdiv($d->durasi_kunjungan, 60);
        $m = $d->durasi_kunjungan % 60;
        $durasiTeks = trim(($j ? $j . ' jam ' : '') . ($m ? $m . ' menit' : ''));
    @endphp

    {{-- Remah roti --}}
    <nav class="text-xs text-gray-500" aria-label="Remah roti">
        <a href="{{ route('destinasi.index') }}" class="hover:text-terakota">Jelajahi</a>
        <span class="mx-1">/</span>
        <span>{{ $d->kota->provinsi }}</span>
        <span class="mx-1">/</span>
        <span class="text-gray-700">{{ $d->nama }}</span>
    </nav>

    <div class="mt-3">
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">{{ $d->nama }}</h1>
        <p class="mt-2 text-sm text-gray-500">
            {{ $d->kota->nama_kota }}, {{ $d->kota->provinsi }} &bull; {{ $d->kategori }}
            &bull; <span class="font-semibold text-terakota">&#9733; {{ number_format($d->rating, 1) }} / 5</span>
        </p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first() }}</div>
    @endif

    {{-- Foto --}}
    <img src="{{ asset($d->foto ?? 'images/placeholder.jpg') }}" alt="{{ $d->nama }}"
        class="mt-6 h-[260px] w-full rounded-2xl object-cover sm:h-[360px]">

    <div class="mt-8 grid items-start gap-8 lg:grid-cols-[1fr_400px]">

        {{-- ===== Kiri: informasi ===== --}}
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">Tentang tempat ini</h2>
            <p class="mt-3 text-sm leading-relaxed text-gray-600">
                {{ $d->deskripsi ?: 'Belum ada deskripsi untuk destinasi ini.' }}
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-gray-200 bg-white p-4">
                    <svg class="h-5 w-5 text-hijau" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 6v6l4 2" />
                    </svg>
                    <p class="mt-3 text-sm font-bold text-gray-900">Jam buka</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $jam($d->jam_buka) }}–{{ $jam($d->jam_tutup) }}</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4">
                    <svg class="h-5 w-5 text-hijau" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                        <path d="M13 5v2M13 17v2M13 11v2" />
                    </svg>
                    <p class="mt-3 text-sm font-bold text-gray-900">Informasi tiket</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $rupiah($d->harga_tiket) }}</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4">
                    <svg class="h-5 w-5 text-hijau" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 2h4" />
                        <path d="M12 14v-4" />
                        <circle cx="12" cy="14" r="8" />
                    </svg>
                    <p class="mt-3 text-sm font-bold text-gray-900">Durasi kunjungan</p>
                    <p class="mt-1 text-xs text-gray-500">±{{ $durasiTeks }}</p>
                </div>
            </div>

            {{-- Tambah ke perjalanan --}}
            <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5">
                @guest
                    <p class="text-sm text-gray-600">Masuk untuk menambahkan tempat ini ke perjalanan Anda.</p>
                    <a href="{{ route('login') }}"
                        class="mt-3 inline-flex h-11 items-center rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                        Masuk
                    </a>
                @endguest

                @auth
                    @if ($perjalananKota->isEmpty())
                        <p class="text-sm text-gray-600">
                            Anda belum punya perjalanan ke {{ $d->kota->nama_kota }}. Buat dulu untuk menambahkan tempat ini.
                        </p>
                        <a href="{{ route('perjalanan.preferensi', ['kota' => $d->kota_id]) }}"
                            class="mt-3 inline-flex h-11 items-center rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                            Buat perjalanan ke {{ $d->kota->nama_kota }}
                        </a>
                    @else
                        <form id="form-tambah" method="POST"
                            data-aksi="{{ route('perjalanan.tempat.tambah', ['perjalanan' => '__ID__']) }}"
                            action="{{ route('perjalanan.tempat.tambah', $perjalananKota->first()) }}">
                            @csrf
                            <input type="hidden" name="destinasi_id" value="{{ $d->id }}">

                            <label for="pilih-perjalanan" class="mb-1.5 block text-xs font-semibold text-gray-800">
                                Tambahkan ke perjalanan
                            </label>
                            <div class="flex flex-wrap gap-3">
                                <select id="pilih-perjalanan"
                                    class="h-12 min-w-[220px] flex-1 rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                                    @foreach ($perjalananKota as $p)
                                        <option value="{{ $p->id }}" data-sudah="{{ $p->sudah ? 1 : 0 }}">
                                            {{ $p->judul }}
                                            ({{ $p->tanggal_mulai->translatedFormat('j M Y') }}){{ $p->sudah ? ' — sudah ditambahkan' : '' }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit" id="tombol-tambah"
                                    class="flex h-12 items-center gap-2 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua disabled:cursor-not-allowed disabled:bg-gray-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                        <path d="M12 5v14M5 12h14" />
                                    </svg>
                                    Tambah ke perjalanan
                                </button>
                            </div>
                        </form>
                    @endif
                @endauth
            </div>
        </div>

        {{-- ===== Kanan: peta ===== --}}
        <aside>
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                <div id="peta-detail" class="h-[240px] w-full" role="img" aria-label="Peta lokasi {{ $d->nama }}">
                </div>
            </div>
            <p class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                {{ $d->kota->nama_kota }}, {{ $d->kota->provinsi }}
            </p>
            <a href="https://www.openstreetmap.org/?mlat={{ $d->latitude }}&mlon={{ $d->longitude }}#map=16/{{ $d->latitude }}/{{ $d->longitude }}"
                target="_blank" rel="noopener"
                class="mt-1 inline-block text-xs font-semibold text-terakota hover:underline">
                Buka di OpenStreetMap &rarr;
            </a>
        </aside>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        (function() {
            // Peta lokasi
            const titik = [{{ (float) $destinasi->latitude }}, {{ (float) $destinasi->longitude }}];
            const peta = L.map('peta-detail', {
                zoomControl: false,
                scrollWheelZoom: false
            }).setView(titik, 14);
            L.control.zoom({
                position: 'bottomright'
            }).addTo(peta);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(peta);

            const ikon = L.divIcon({
                className: '',
                iconAnchor: [14, 14],
                html: '<span class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-white bg-terakota text-xs font-bold text-white shadow">1</span>'
            });
            L.marker(titik, {
                icon: ikon
            }).addTo(peta);

            // Pilih perjalanan: ubah tujuan form dan matikan tombol bila tempat sudah ada
            const form = document.getElementById('form-tambah');
            const pilih = document.getElementById('pilih-perjalanan');
            const tombol = document.getElementById('tombol-tambah');

            if (form && pilih && tombol) {
                function sinkron() {
                    const opsi = pilih.options[pilih.selectedIndex];
                    form.action = form.dataset.aksi.replace('__ID__', pilih.value);
                    tombol.disabled = opsi.dataset.sudah === '1';
                }
                pilih.addEventListener('change', sinkron);
                sinkron();
            }
        })();
    </script>
@endpush
