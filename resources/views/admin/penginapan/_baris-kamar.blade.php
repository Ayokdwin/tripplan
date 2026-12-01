@php
    $galatNama = $errors->first("tipe_kamar.$i.nama_tipe");
    $galatHarga = $errors->first("tipe_kamar.$i.harga_per_malam");
    $dasar = 'h-12 w-full rounded-xl border bg-white px-4 text-sm focus:outline-none focus:ring-2';
@endphp

<div data-baris class="rounded-xl bg-krem p-4">
    <input type="hidden" name="tipe_kamar[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">

    <div class="grid items-start gap-3 sm:grid-cols-[1.4fr_1fr_auto]">
        <div>
            <label class="mb-1 block text-[11px] font-semibold text-gray-600">Nama tipe</label>
            <input type="text" name="tipe_kamar[{{ $i }}][nama_tipe]" value="{{ $row['nama_tipe'] ?? '' }}"
                placeholder="Deluxe" required
                class="{{ $dasar }} {{ $galatNama ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-gray-200 focus:border-terakota focus:ring-terakota/20' }}">
            @if ($galatNama)
                <p class="mt-1 text-xs text-red-600">{{ $galatNama }}</p>
            @endif
        </div>

        <div>
            <label class="mb-1 block text-[11px] font-semibold text-gray-600">Harga per malam (Rp)</label>
            <input type="number" min="1" step="1" name="tipe_kamar[{{ $i }}][harga_per_malam]"
                value="{{ $row['harga_per_malam'] ?? '' }}" placeholder="650000" required
                class="{{ $dasar }} {{ $galatHarga ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-gray-200 focus:border-terakota focus:ring-terakota/20' }}">
            @if ($galatHarga)
                <p class="mt-1 text-xs text-red-600">{{ $galatHarga }}</p>
            @endif
        </div>

        <button type="button" data-hapus-baris
            class="mt-5 h-12 rounded-xl px-3 text-xs font-semibold text-terakota hover:bg-white sm:mt-[22px]">
            Hapus
        </button>
    </div>
</div>
