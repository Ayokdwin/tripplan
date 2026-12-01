@php
    $d = $item->destinasi;
    $jam = fn($t) => $t ? str_replace(':', '.', substr($t, 0, 5)) : '--.--';
    $faktor = config('itinerary.faktor_jalan', 1.3);
    $kecepatan = config('itinerary.kecepatan_kmh', 30);
    $menitTempuh =
        $item->jarak_dari_sebelumnya !== null
            ? (int) round((($item->jarak_dari_sebelumnya * $faktor) / $kecepatan) * 60)
            : null;
@endphp

<li data-item="{{ $item->id }}" draggable="true"
    class="flex cursor-grab items-center gap-3 rounded-xl bg-gray-50 px-3 py-2.5 active:cursor-grabbing">

    <span class="w-12 shrink-0 text-sm font-bold text-terakota">
        {{ $item->terjadwal ? $jam($item->jam_mulai) : '—' }}
    </span>

    <svg class="h-4 w-4 shrink-0 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
        <circle cx="12" cy="10" r="3" />
    </svg>

    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-semibold text-gray-900">{{ $d->nama }}</p>
        <p class="truncate text-xs text-gray-500">
            {{ $d->kategori }} &bull; {{ $d->durasi_kunjungan }} mnt
            @if ($item->terjadwal)
                &bull; {{ $jam($item->jam_mulai) }}–{{ $jam($item->jam_selesai) }}
            @endif
            @if (!$pertama && $menitTempuh !== null && $item->terjadwal)
                &bull; ± {{ number_format($item->jarak_dari_sebelumnya, 1, ',', '.') }} km ({{ $menitTempuh }} mnt)
            @endif
        </p>
        <p class="text-[11px] text-gray-400">Buka {{ substr($d->jam_buka, 0, 5) }}–{{ substr($d->jam_tutup, 0, 5) }}
        </p>
    </div>

    <form method="POST"
        action="{{ route('perjalanan.itinerary.item.hapus', [$item->itinerary->perjalanan_id, $item->id]) }}"
        onsubmit="return confirm('Hapus {{ addslashes($d->nama) }} dari perjalanan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-lg p-1.5 text-gray-400 hover:bg-red-50 hover:text-red-700" title="Hapus"
            aria-label="Hapus {{ $d->nama }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6" />
            </svg>
        </button>
    </form>

    <span class="text-gray-400" aria-hidden="true" title="Geser untuk memindahkan">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
            <circle cx="9" cy="6" r="1.5" />
            <circle cx="15" cy="6" r="1.5" />
            <circle cx="9" cy="12" r="1.5" />
            <circle cx="15" cy="12" r="1.5" />
            <circle cx="9" cy="18" r="1.5" />
            <circle cx="15" cy="18" r="1.5" />
        </svg>
    </span>
</li>
