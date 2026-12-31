<header
    class="mx-4 lg:mx-6 mt-4 h-14 px-4 lg:px-5 rounded-full bg-linear-to-r from-[#DCE9DE] via-[#F5EFE6] to-[#EBDAC3] border border-[#C6D5C7] shadow-[0_6px_18px_-6px_oklch(0.28_0.04_150/0.16)] flex items-center justify-between">
    <div class="min-w-0">
        <h1 class="text-base sm:text-lg font-bold text-[#1B2A20] truncate">@yield('header-title', 'Dashboard Keuangan')</h1>
    </div>

    @php
        // Ganti dengan data user/session jika sudah tersedia; sementara fallback ke 'Pengguna'
        $namaUser = auth()->user()->name ?? (session('user_name') ?? 'Pengguna');
    @endphp

    <div class="flex items-center gap-2 text-xs font-medium shrink-0">
        <span
            class="flex items-center gap-2 text-xs font-medium shrink-0 px-3 py-1.5 rounded-full bg-white/75 text-[#223428] border border-[#C8D6C9]">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
                class="w-3.5 h-3.5 text-[#3B6147] shrink-0">
                <circle cx="12" cy="8" r="5" />
                <path d="M20 21a8 8 0 0 0-16 0" />
            </svg>
            <span>Halo, {{ $namaUser }}</span>
        </span>


        <a href="#"
            class="px-3 py-1.5 rounded-full bg-[#E8F0E8] text-[#2F5239] border border-[#BED0BF] hover:bg-[#D8E6D9] transition">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
                class="w-4 h-4 lucide lucide-settings">
                <path
                    d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
                <circle cx="12" cy="12" r="3" />
            </svg>
        </a>


        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="px-3 py-1.5 rounded-full bg-[#F9EAE6]
                text-[#964235] border border-[#E5C1B8]
                hover:bg-[#F2D8D1] transition cursor-pointer"
                title="Logout">

                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.25"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="w-4 h-4">

                    <path d="m16 17 5-5-5-5" />
                    <path d="M21 12H9" />
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                </svg>
            </button>
        </form>
    </div>
</header>
