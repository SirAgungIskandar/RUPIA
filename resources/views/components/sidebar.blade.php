<aside
    class="flex my-4 ml-4 w-60 shrink-0 min-h-[calc(100vh-2rem)] rounded-3xl bg-linear-to-b from-[#18221C] via-[#1C2821] to-[#24201A] border border-[#8FA893]/20 shadow-[0_14px_28px_-8px_oklch(0.16_0.02_155/0.35)] text-[#E6ECE7] p-4 flex-col">

    <a href="{{ url('/dashboard') }}"
        class="w-full flex items-center justify-center gap-2.5 text-[#E8EFE9] hover:text-white transition pb-3 border-b border-white/10">
        <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-[#6D9173]/25 text-[#A7C4AB]">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="w-4 h-4 lucide lucide-wallet-minimal">
                <path d="M17 14h.01" />
                <path d="M7 7h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14" />
            </svg>
        </span>


        <span class="text-2xl font-extrabold tracking-tight text-inherit leading-none mb-2">RUPIA</span>
    </a>
    </a>

    <nav class="space-y-1.5 text-sm font-medium flex-1 mt-3">
        <a href="{{ url('/dashboard') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('dashboard') ? 'text-white font-semibold bg-linear-to-r from-[#587C60] to-[#8C7A5B] shadow-[0_4px_12px_-4px_oklch(0.20_0.03_150/0.45)]' : 'text-[#A8B5AB] hover:text-white hover:bg-white/6' }}">
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/transaksi') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('transaksi*') ? 'text-white font-semibold bg-linear-to-r from-[#587C60] to-[#8C7A5B] shadow-[0_4px_12px_-4px_oklch(0.20_0.03_150/0.45)]' : 'text-[#A8B5AB] hover:text-white hover:bg-white/6' }}">
            <span>Transaksi</span>
        </a>

        <a href="{{ url('/laporan') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('laporan*') ? 'text-white font-semibold bg-linear-to-r from-[#587C60] to-[#8C7A5B] shadow-[0_4px_12px_-4px_oklch(0.20_0.03_150/0.45)]' : 'text-[#A8B5AB] hover:text-white hover:bg-white/6' }}">
            <span>Laporan</span>
        </a>

        <a href="{{ url('/about') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('about*') ? 'text-white font-semibold bg-linear-to-r from-[#587C60] to-[#8C7A5B] shadow-[0_4px_12px_-4px_oklch(0.20_0.03_150/0.45)]' : 'text-[#A8B5AB] hover:text-white hover:bg-white/6' }}">
            <span>About Us</span>
        </a>
    </nav>
</aside>
