@props([
    'title' => 'Tentang RUPIA',
    'headerTitle' => 'About Us',
])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="min-h-screen flex">
        <x-sidebar></x-sidebar>
    
        <div class="flex-1 flex flex-col">
            <x-navbar :title="$headerTitle"></x-navbar>
            <main class="p-4 lg:p-6">
                @php
                    $developers = [
                        ['name' => 'Ibnu Yazid Syach', 'role' => 'Fullstack Developer'],
                        ['name' => 'Anggota 2', 'role' => 'Backend Developer'],
                        ['name' => 'Anggota 3', 'role' => 'Frontend Developer'],
                        ['name' => 'Anggota 4', 'role' => 'UI/UX Designer'],
                        ['name' => 'Anggota 5', 'role' => 'Quality Assurance'],
                    ];
                @endphp

                <div class="space-y-5">
                    <section class="overflow-hidden rounded-3xl bg-zinc-950 text-white">
                        <div class="grid gap-6 px-6 py-8 sm:px-8 lg:grid-cols-[1fr_auto] lg:items-end">
                            <div>
                                <p class="mb-3 text-xs font-bold uppercase tracking-[0.2em] text-rose-400">Tentang RUPIA</p>
                                <h2 class="max-w-2xl text-2xl font-extrabold leading-tight sm:text-4xl">
                                    Kelola keuangan lebih tenang, jelas, dan terukur.
                                </h2>
                                <p class="mt-4 max-w-2xl text-sm leading-6 text-zinc-300 sm:text-base">
                                    RUPIA membantu mencatat pemasukan, pengeluaran, dan tujuan finansial melalui antarmuka yang sederhana dan mudah dipahami.
                                </p>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach ([['100%', 'Mudah'], ['24/7', 'Akses'], ['5', 'Pengembang']] as [$value, $label])
                                    <div class="min-w-24 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center">
                                        <p class="text-xl font-extrabold text-rose-400">{{ $value }}</p>
                                        <p class="mt-1 text-xs text-zinc-400">{{ $label }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <section class="grid gap-5 lg:grid-cols-2">
                        <article class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-rose-500">Cerita RUPIA</p>
                            <h3 class="mt-2 text-xl font-bold text-zinc-900">Siapa RUPIA?</h3>
                            <p class="mt-4 text-sm leading-7 text-zinc-600">
                                RUPIA lahir dari kebutuhan pencatatan keuangan yang cepat, ringan, dan tidak membingungkan. Setiap data disusun agar mudah dibaca dan ditindaklanjuti.
                            </p>
                        </article>

                        <article class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-rose-500">Tujuan Kami</p>
                            <h3 class="mt-2 text-xl font-bold text-zinc-900">Visi & Misi</h3>
                            <div class="mt-4 space-y-3">
                                <div class="rounded-2xl bg-zinc-50 p-4">
                                    <p class="text-xs font-bold text-zinc-400">VISI</p>
                                    <p class="mt-1 text-sm leading-6 text-zinc-700">Menjadi ruang pengelolaan finansial yang praktis dan dapat diandalkan setiap hari.</p>
                                </div>
                                <div class="rounded-2xl bg-zinc-50 p-4">
                                    <p class="text-xs font-bold text-zinc-400">MISI</p>
                                    <p class="mt-1 text-sm leading-6 text-zinc-700">Menghadirkan pencatatan yang ringan, konsisten, dan bebas distraksi.</p>
                                </div>
                            </div>
                        </article>
                    </section>

                    <section class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-rose-500">Tim Pengembang</p>
                                <h3 class="mt-2 text-xl font-bold text-zinc-900">Orang di Balik RUPIA</h3>
                            </div>
                            <p class="text-sm text-zinc-500">5 anggota tim</p>
                        </div>

                        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                            @foreach ($developers as $developer)
                                <article class="rounded-2xl border border-zinc-200 p-4 text-center transition hover:border-rose-200 hover:bg-rose-50/30">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-zinc-950 text-sm font-extrabold text-rose-400">
                                        {{ collect(explode(' ', $developer['name']))->map(fn ($name) => strtoupper(substr($name, 0, 1)))->take(2)->implode('') }}
                                    </div>
                                    <h4 class="mt-3 text-sm font-bold leading-5 text-zinc-900">{{ $developer['name'] }}</h4>
                                    <p class="mt-1 text-xs text-zinc-500">{{ $developer['role'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>

</html>