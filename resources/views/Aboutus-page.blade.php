@extends('components.layout')

@section('title', 'Tentang RUPIA - RUPIA')
@section('header-title', 'Tentang RUPIA')

@section('content')
    @php
        $developers = [
            ['name' => 'Ibnu Yazid Syach', 'role' => 'Fullstack Developer'],
            ['name' => 'Anggota 2', 'role' => 'Backend Developer'],
            ['name' => 'Anggota 3', 'role' => 'Frontend Developer'],
            ['name' => 'Anggota 4', 'role' => 'UI/UX Designer'],
            ['name' => 'Anggota 5', 'role' => 'Quality Assurance'],
        ];
    @endphp

    <section
        class="bg-linear-to-r from-[#F4F7F4] via-[#FAF8F5] to-[#F6EFE4] border border-[#DCE3DA] rounded-2xl px-5 py-6 sm:px-7 sm:py-7 shadow-[0_6px_16px_-8px_oklch(0.24_0.02_165/0.08)]">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5">
            <div class="min-w-0">
                <p class="typo-eyebrow text-[#4E7254]">Tentang RUPIA</p>
                <h2 class="typo-page-title sm:text-3xl mt-1 text-zinc-900 max-w-2xl leading-tight">
                    Kelola keuangan lebih tenang, jelas, dan terukur.
                </h2>
                <p class="typo-body mt-2.5 text-zinc-600 max-w-2xl">
                    RUPIA membantu mencatat pemasukan, pengeluaran, anggaran bulanan, dan tujuan tabungan
                    melalui antarmuka yang sederhana dan mudah dipahami.
                </p>
            </div>

            <div class="bg-white border border-[#DCE3DA] rounded-xl px-4 py-3 sm:text-right shrink-0">
                <p class="text-xl font-extrabold tabular-nums text-[#2F5239]">{{ count($developers) }}</p>
                <p class="typo-muted text-zinc-600">Pengembang</p>
            </div>
        </div>
    </section>

    <section class="grid gap-5 lg:grid-cols-2">
        <article class="rounded-2xl border border-[#E4E1DA] bg-[#FAF9F6] p-5 sm:p-6 shadow-[0_6px_16px_-8px_oklch(0.24_0.02_165/0.08)]">
            <p class="typo-eyebrow text-[#4E7254]">Cerita RUPIA</p>
            <h3 class="typo-section-title text-lg mt-1 text-zinc-900">Siapa RUPIA?</h3>
            <p class="mt-3 text-sm leading-7 text-zinc-700">
                RUPIA lahir dari kebutuhan pencatatan keuangan yang cepat, ringan, dan tidak
                membingungkan. Setiap data disusun agar mudah dibaca dan ditindaklanjuti.
            </p>
        </article>

        <article class="rounded-2xl border border-[#E4E1DA] bg-[#FAF9F6] p-5 sm:p-6 shadow-[0_6px_16px_-8px_oklch(0.24_0.02_165/0.08)]">
            <p class="typo-eyebrow text-[#4E7254]">Tujuan Kami</p>
            <h3 class="typo-section-title text-lg mt-1 text-zinc-900">Visi &amp; Misi</h3>
            <dl class="mt-3 divide-y divide-[#E4E1DA]">
                <div class="py-3 first:pt-0">
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-[#2F5239]">Visi</dt>
                    <dd class="mt-1 text-sm leading-6 text-zinc-700">
                        Menjadi ruang pengelolaan finansial yang praktis dan dapat diandalkan setiap hari.
                    </dd>
                </div>
                <div class="py-3 last:pb-0">
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-[#2F5239]">Misi</dt>
                    <dd class="mt-1 text-sm leading-6 text-zinc-700">
                        Menghadirkan pencatatan yang ringan, konsisten, dan bebas distraksi.
                    </dd>
                </div>
            </dl>
        </article>
    </section>

    <section class="rounded-2xl border border-[#E4E1DA] bg-[#FAF9F6] p-5 sm:p-6 shadow-[0_6px_16px_-8px_oklch(0.24_0.02_165/0.08)]">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="typo-eyebrow text-[#4E7254]">Tim Pengembang</p>
                <h3 class="typo-section-title text-lg mt-1 text-zinc-900">Orang di Balik RUPIA</h3>
            </div>
            <p class="typo-muted text-zinc-600 tabular-nums">{{ count($developers) }} anggota tim</p>
        </div>

        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($developers as $developer)
                <article
                    class="rounded-xl border border-[#E4E1DA] bg-white p-4 text-center transition-colors motion-reduce:transition-none hover:border-[#B2CBB4] hover:bg-[#EEF3EE]/40">
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#EEF3EE] border border-[#B2CBB4] text-sm font-bold text-[#2F5239]"
                        aria-hidden="true">
                        {{ collect(explode(' ', $developer['name']))->map(fn($name) => strtoupper(substr($name, 0, 1)))->take(2)->implode('') }}
                    </div>
                    <h4 class="mt-3 text-sm font-semibold leading-5 text-zinc-900">{{ $developer['name'] }}</h4>
                    <p class="mt-1 text-xs text-zinc-600">{{ $developer['role'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
