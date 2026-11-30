@props([
    'title' => 'Dashboard Keuangan',
])


<heade class="h-16 bg-white border-b border-zinc-200 px-4 lg:px-6 flex items-center">
    <div>
        <h1 class="text-sm sm:text-base font-bold text-zinc-900">{{ $title }}</h1>
    </div>

    <div>
        <a href="#"
            class="px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 border border-zinc-200 hover:bg-zinc-200/70 transition">
            Profil
        </a>
        <a href="#"
            class="px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 border border-zinc-200 hover:bg-zinc-200/70 transition">
            signout
        </a>

    </div>
</heade>
