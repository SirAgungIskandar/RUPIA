@extends('components.layout')

@section('title', 'Tentang RUPIA - RUPIA')
@section('header-title', 'Tentang RUPIA')

@section('content')
    <section class="overflow-hidden rounded-3xl bg-zinc-950 text-white">
        <div class="grid gap-6 px-6 py-8 sm:px-8 lg:grid-cols-[1fr_auto] lg:items-end">
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.2em] text-rose-400">Tentang RUPIA</p>
                <h2 class="max-w-2xl text-2xl font-extrabold leading-tight sm:text-4xl">
                    Kelola keuangan lebih tenang, jelas, dan terukur.
                </h2>
                <p class="mt-4 max-w-2xl text-sm leading-6 text-zinc-300 sm:text-base">
                    RUPIA membantu mencatat pemasukan, pengeluaran, dan tujuan finansial melalui
                    antarmuka yang sederhana dan mudah dipahami.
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

    <section class="grid gap-6 lg:grid-cols-2">
        <article class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-rose-500">Cerita RUPIA</p>
            <h3 class="mt-2 text-xl font-bold text-zinc-900">Siapa RUPIA?</h3>
            <p class="mt-4 text-sm leading-7 text-zinc-600">
                RUPIA lahir dari kebutuhan pencatatan keuangan yang cepat, ringan, dan tidak
                membingungkan. Setiap data disusun agar mudah dibaca dan ditindaklanjuti.
            </p>
        </article>

        <article class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-rose-500">Tujuan Kami</p>
            <h3 class="mt-2 text-xl font-bold text-zinc-900">Visi & Misi</h3>
            <div class="mt-4 space-y-3">
                <div class="rounded-2xl bg-zinc-50 p-4">
                    <p class="text-xs font-bold text-zinc-400">VISI</p>
                    <p class="mt-1 text-sm leading-6 text-zinc-700">
                        Menjadi ruang pengelolaan finansial yang praktis dan dapat diandalkan setiap hari.
                    </p>
                </div>
                <div class="rounded-2xl bg-zinc-50 p-4">
                    <p class="text-xs font-bold text-zinc-400">MISI</p>
                    <p class="mt-1 text-sm leading-6 text-zinc-700">
                        Menghadirkan pencatatan yang ringan, konsisten, dan bebas distraksi.
                    </p>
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

        <div class="mt-5 grid items-start gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($developers as $index => $developer)
                @php
                    $initials = collect(explode(' ', $developer->name))
                        ->map(fn($name) => strtoupper(substr($name, 0, 1)))
                        ->take(2)
                        ->implode('');
                    $hasDbPhoto = !empty($developer->photo_mime);
                @endphp

                <article
                    class="group rounded-2xl border border-zinc-200 bg-zinc-50/50 p-4 text-center transition duration-300 hover:-translate-y-1 hover:border-rose-200 hover:bg-rose-50/30 hover:shadow-lg [perspective:900px]">
                    {{-- Bagian 2: Wrapper 3D --}}
                    <div
                        class="relative mx-auto h-24 w-24 transition-transform duration-500 ease-out [transform-style:preserve-3d] group-hover:scale-105 group-hover:[transform:rotateX(12deg)_rotateY(-14deg)]">
                        {{-- Bagian 3: Lapisan belakang 3D --}}
                        <div
                            class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-rose-500/30 via-rose-400/10 to-zinc-900/20 transition-transform duration-500 group-hover:translate-x-1.5 group-hover:translate-y-1.5 group-hover:[transform:translateZ(-12px)]">
                        </div>

                        {{-- Bagian 3: Foto dari DB atau fallback inisial 3D --}}
                        @if ($hasDbPhoto)
                            <img
                                src="{{ url('/about/photo/' . $developer->id) }}"
                                alt="Foto {{ $developer->name }}"
                                class="relative h-24 w-24 rounded-2xl border-2 border-white object-cover object-top shadow-md transition-transform duration-500 group-hover:[transform:translateZ(18px)]">
                        @else
                            <div
                                class="relative flex h-24 w-24 items-center justify-center rounded-2xl border-2 border-rose-400/30 bg-zinc-950 text-lg font-extrabold text-rose-400 shadow-md transition-transform duration-500 group-hover:[transform:translateZ(18px)]">
                                {{ $initials }}
                            </div>
                        @endif
                    </div>

                    <button
                        type="button"
                        onclick="toggleDeveloperInfo({{ $index }})"
                        id="btn-dev-{{ $index }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-zinc-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-400">
                        <span>Lihat Profil</span>
                        <svg id="icon-dev-{{ $index }}" class="h-3.5 w-3.5 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Keterangan Nama & Jobdesk (muncul saat tombol ditekan) --}}
                    <div
                        id="info-dev-{{ $index }}"
                        class="mt-3 hidden rounded-xl border border-rose-100 bg-white p-3 text-left shadow-sm">
                        <p class="text-xs font-extrabold text-zinc-900">{{ $developer->name }}</p>
                        <p class="mt-0.5 text-[11px] font-medium text-zinc-400">NIM: {{ $developer->nim }}</p>
                        <span class="mt-2 inline-block rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-bold text-rose-600">
                            {{ $developer->role }}
                        </span>
                        <p class="mt-2 text-xs leading-relaxed text-zinc-600">
                            {{ $developer->jobdesk }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <script>
        function toggleDeveloperInfo(index) {
            const infoBox = document.getElementById(`info-dev-${index}`);
            const btn = document.getElementById(`btn-dev-${index}`);
            const icon = document.getElementById(`icon-dev-${index}`);
            const isHidden = infoBox.classList.contains('hidden');

            if (isHidden) {
                infoBox.classList.remove('hidden');
                btn.querySelector('span').textContent = 'Tutup Profil';
                btn.classList.replace('bg-zinc-900', 'bg-rose-600');
                icon.classList.add('rotate-180');
            } else {
                infoBox.classList.add('hidden');
                btn.querySelector('span').textContent = 'Lihat Profil';
                btn.classList.replace('bg-rose-600', 'bg-zinc-900');
                icon.classList.remove('rotate-180');
            }
        }
    </script>
@endsection