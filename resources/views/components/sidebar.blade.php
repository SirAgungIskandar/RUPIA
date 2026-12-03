<aside
    class="flex my-4 ml-4 w-60 shrink-0 min-h-[calc(100vh-2rem)] rounded-3xl bg-black/95 backdrop-blur-md border border-white/10 shadow-xl shadow-black/30 text-zinc-200 p-4 flex-col">

    <a href="{{ url('/dashboard') }}"
        class="w-full flex items-center justify-center gap-2.5 text-zinc-200 hover:text-white transition">
        <span class="inline-flex items-center justify-center w-7 h-7">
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

    <nav class="space-y-1.5 text-sm font-medium flex-1 mt-2">
        <a href="{{ url('/dashboard') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('dashboard') ? 'text-rose-400 font-semibold' : 'text-zinc-400 hover:text-rose-400' }}">
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/transaksi') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('transaksi*') ? 'text-rose-400 font-semibold' : 'text-zinc-400 hover:text-rose-400' }}">
            <span>Transaksi</span>
        </a>

        <a href="{{ url('/laporan') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('laporan*') ? 'text-rose-400 font-semibold' : 'text-zinc-400 hover:text-rose-400' }}">
            <span>Laporan</span>
        </a>

        <a href="{{ url('/about') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('about*') ? 'text-rose-400 font-semibold' : 'text-zinc-400 hover:text-rose-400' }}">
            <span>About Us</span>
        </a>
    </nav>
</aside>
