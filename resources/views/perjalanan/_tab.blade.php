@php
    $tab = [
        ['kunci' => 'ringkasan',  'label' => 'Ringkasan',            'route' => 'perjalanan.dashboard'],
        ['kunci' => 'tempat',     'label' => 'Tempat kunjungan',     'route' => 'perjalanan.tempat'],
        ['kunci' => 'rencana',    'label' => 'Rencana harian',       'route' => 'perjalanan.rencana'],
        ['kunci' => 'penginapan', 'label' => 'Penginapan & booking', 'route' => 'penginapan'],
    ];
@endphp

<nav class="mt-6 flex gap-8 overflow-x-auto border-b border-gray-200" aria-label="Bagian perjalanan">
    @foreach ($tab as $t)
        <a href="{{ Route::has($t['route']) ? route($t['route'], $perjalanan) : '#' }}"
           @class([
               'relative whitespace-nowrap pb-3 text-sm font-semibold transition-colors',
               'text-terakota after:absolute after:inset-x-0 after:-bottom-px after:h-0.5 after:bg-terakota' => $aktif === $t['kunci'],
               'text-gray-500 hover:text-gray-900' => $aktif !== $t['kunci'],
           ])
           @if ($aktif === $t['kunci']) aria-current="page" @endif>
            {{ $t['label'] }}
        </a>
    @endforeach
</nav>
