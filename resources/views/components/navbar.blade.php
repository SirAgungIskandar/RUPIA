@props([
    'title' => 'Dashboard Keuangan',
])

<header
    class="mx-4 lg:mx-6 mt-4 h-14 px-4 lg:px-5 rounded-full bg-white/95 backdrop-blur-md border border-zinc-200 shadow-sm flex items-center justify-between">
    <div class="min-w-0">
        <h1 class="text-sm sm:text-base font-bold text-zinc-900 truncate">{{ $title }}</h1>
    </div>

    <div class="flex items-center gap-2 text-xs font-medium shrink-0">
        <a href="#"
            class="px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 border border-zinc-200 hover:bg-zinc-200/70 transition">
            Profil
        </a>
        <a href="#"
            class="px-3 py-1.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 transition">
            signout
        </a>
    </div>
</header>
