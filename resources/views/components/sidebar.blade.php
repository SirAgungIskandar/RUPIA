<aside
    class="flex my-4 ml-4 w-60 shrink-0 min-h-[calc(100vh-2rem)] rounded-3xl bg-black/95 backdrop-blur-md border border-white/10 shadow-xl shadow-black/30 text-zinc-200 p-4 flex-col">
    <a href="{{ url('/dashboard') }}"
        class="flex items-center gap-2.5 px-2.5 py-2.5 mb-5 rounded-2xl hover:text-rose-400 transition">
        <span class="w-5 h-5 rounded-md border border-zinc-500/60 inline-block"></span>
        <span class="text-lg font-extrabold tracking-wide text-inherit">RUPIA</span>
    </a>

    <nav class="space-y-1.5 text-sm font-medium flex-1">
        <a href="{{ url('/dashboard') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('dashboard') ? 'text-rose-400 font-semibold' : 'text-zinc-400 hover:text-rose-400' }}">
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/transaksi') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('transaksi*') ? 'text-rose-400 font-semibold' : 'text-zinc-400 hover:text-rose-400' }}">
            <span>Transaksi</span>
        </a>

        <a href="{{ url('/kategori') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->is('kategori*') ? 'text-rose-400 font-semibold' : 'text-zinc-400 hover:text-rose-400' }}">
            <span>Kategori</span>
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
