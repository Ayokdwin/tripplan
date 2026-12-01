<footer class="mt-16 border-t border-gray-200 bg-white">
    <div
        class="mx-auto flex max-w-[1440px] flex-col gap-6 px-6 py-8 lg:px-10 md:flex-row md:items-center md:justify-between">

        <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-terakota text-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 2 11 13" />
                    <path d="M22 2 15 22l-4-9-9-4 20-7Z" />
                </svg>
            </span>
            <div>
                <p class="text-sm font-extrabold tracking-tight text-gray-900">TRIPPLAN</p>
                <p class="text-xs text-gray-500">Sedikit rencana. Banyak cerita.</p>
            </div>
        </div>

        <ul class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-terakota">Beranda</a></li>
            <li><a href="{{ Route::has('destinasi.index') ? route('destinasi.index') : '#' }}"
                    class="hover:text-terakota">Jelajahi</a></li>
            @auth
                <li><a href="{{ Route::has('perjalanan.index') ? route('perjalanan.index') : '#' }}"
                        class="hover:text-terakota">Perjalanan saya</a></li>
            @endauth
        </ul>

        <div class="text-xs text-gray-500 md:text-right">
            <p>&copy; {{ date('Y') }} TRIPPLAN &middot; Semua rencana dalam satu tempat.</p>
            <p class="mt-1">Pemesanan penginapan bersifat simulasi, tanpa pembayaran.</p>
        </div>
    </div>
</footer>
