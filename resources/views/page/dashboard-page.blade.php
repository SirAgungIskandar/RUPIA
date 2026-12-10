@extends('components.layout')

@section('title', 'Dashboard - RUPIA')
@section('header-title', 'Dashboard Keuangan')

@section('content')

    {{-- 1. BANNER OVERVIEW ATAS --}}
    <section
        class="bg-linear-to-r from-[#F4F7F4] via-[#FAF8F5] to-[#F6EFE4] border border-[#DCE3DA] rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-[0_6px_16px_-6px_oklch(0.24_0.02_165/0.08)]">
        <div>
            <p class="typo-eyebrow text-[#4E7254]">Financial Overview</p>
            <h2 class="typo-page-title mt-1 text-zinc-900">Kelola keuanganmu dengan lebih baik.</h2>
            <p class="typo-body mt-1 text-zinc-600">Pantau pemasukan, pengeluaran, dan sisa saldo secara berkala.</p>
        </div>

        {{-- Kotak Tanggal Otomatis --}}
        <div
            class="bg-white/90 border border-[#DCE3DA] rounded-xl px-4 py-3 sm:text-right shrink-0 shadow-[0_2px_0_0_#DCE3DA,0_4px_10px_-4px_oklch(0.15_0_0/0.06)]">
            <span class="typo-muted text-zinc-500 block">Hari ini</span>
            <span class="text-sm font-bold text-zinc-800 mt-0.5 block">
                {{ now()->translatedFormat('d M Y') }}
            </span>
        </div>
    </section>

    {{-- 2. TIGA CARD STATISTIK UTAMA (URUTAN: PEMASUKAN | PENGELUARAN | SISA SALDO DI KANAN) --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Card 1 (Kiri): Total Pemasukan (Hijau Matte + Teks Gelap Jelas) --}}
        <div
            class="group bg-linear-to-br from-[#E2EFE4] to-[#C8DEC9] border border-[#B2CBB4] text-zinc-900 rounded-2xl p-6 flex flex-col justify-between relative overflow-hidden shadow-[0_4px_0_0_#9DBB9F,0_10px_20px_-8px_oklch(0.42_0.07_150/0.14)] hover:-translate-y-0.5 hover:shadow-[0_6px_0_0_#8EAEA0,0_14px_24px_-8px_oklch(0.42_0.07_150/0.18)] active:translate-y-0.5 active:shadow-[0_2px_0_0_#9DBB9F] transition-all duration-150">
            <div class="flex items-center justify-between gap-2">
                <span class="typo-eyebrow text-[#2F5239]">Total Pemasukan</span>
                <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-[#2F5239]/12 text-[#24422C] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3">
                        <path d="M17 7 7 17" />
                        <path d="M17 17H7V7" />
                    </svg>
                    Income
                </span>
            </div>

            <div class="mt-5">
                <p
                    class="typo-amount-hero text-2xl sm:text-3xl font-extrabold tracking-tight tabular-nums text-[#1E3A26] leading-tight">
                    Rp 0
                </p>
                <p class="typo-muted text-[#3D5C46] mt-1.5">Total seluruh pemasukan tercatat</p>
            </div>
        </div>

        {{-- Card 2 (Tengah): Total Pengeluaran (Merah Matte + Teks Gelap Jelas) --}}
        <div
            class="group bg-linear-to-br from-[#F6E2DF] to-[#E6C2BC] border border-[#D6A69E] text-zinc-900 rounded-2xl p-6 flex flex-col justify-between relative overflow-hidden shadow-[0_4px_0_0_#C49087,0_10px_20px_-8px_oklch(0.48_0.11_25/0.14)] hover:-translate-y-0.5 hover:shadow-[0_6px_0_0_#B67F76,0_14px_24px_-8px_oklch(0.48_0.11_25/0.18)] active:translate-y-0.5 active:shadow-[0_2px_0_0_#C49087] transition-all duration-150">
            <div class="flex items-center justify-between gap-2">
                <span class="typo-eyebrow text-[#7D3227]">Total Pengeluaran</span>
                <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-[#7D3227]/12 text-[#66241A] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3">
                        <path d="M7 17 17 7" />
                        <path d="M7 7h10v10" />
                    </svg>
                    Expense
                </span>
            </div>

            <div class="mt-5">
                <p
                    class="typo-amount-hero text-2xl sm:text-3xl font-extrabold tracking-tight tabular-nums text-[#5C1E15] leading-tight">
                    Rp 0
                </p>
                <p class="typo-muted text-[#6E3E37] mt-1.5">Total seluruh pengeluaran tercatat</p>
            </div>
        </div>

        {{-- Card 3 (Kanan): Sisa Saldo (Gradasi Biru Matte + Teks Putih Jelas) --}}
        <div
            class="group bg-linear-to-br from-[#3B5E7C] via-[#4C7394] to-[#658EAD] border border-[#496F8F] text-white rounded-2xl p-6 flex flex-col justify-between relative overflow-hidden shadow-[0_5px_0_0_#294359,0_12px_22px_-8px_oklch(0.38_0.07_240/0.24)] hover:-translate-y-0.5 hover:shadow-[0_7px_0_0_#21374A,0_16px_26px_-8px_oklch(0.38_0.07_240/0.30)] active:translate-y-0.5 active:shadow-[0_2px_0_0_#294359] transition-all duration-150">
            <div class="flex items-center justify-between gap-2 relative z-10">
                <span class="typo-eyebrow text-white/90">Sisa Saldo</span>
                <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-white/15 text-white shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3">
                        <path
                            d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                    </svg>
                    Balance
                </span>
            </div>

            <div class="mt-5 relative z-10">
                <p
                    class="typo-amount-hero text-2xl sm:text-3xl font-extrabold tracking-tight tabular-nums text-white leading-tight">
                    Rp 0
                </p>
                <p class="typo-muted text-white/85 mt-1.5">Saldo bersih saat ini</p>
            </div>
        </div>

    </section>

    {{-- 3. AKSES CEPAT (QUICK ACCESS) --}}
    <section
        class="bg-[#FAF9F6] border border-[#E4E1DA] rounded-2xl p-6 shadow-[0_6px_16px_-8px_oklch(0.24_0.02_165/0.08)]">
        <div class="flex items-center justify-between">
            <div>
                <p class="typo-eyebrow text-[#4E7254]">Quick Access</p>
                <h3 class="typo-section-title mt-1 text-zinc-900">Akses Cepat</h3>
                <p class="typo-body text-zinc-500">Pilih aktivitas yang ingin kamu lakukan segera.</p>
            </div>
        </div>

        {{-- Grid Kartu Tombol Aksi --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">

            {{-- Aksi 1: Catat Transaksi --}}
            <a href="#"
                class="group bg-white border border-[#E4E1DA] rounded-xl p-4 flex items-center justify-between shadow-[0_2px_0_0_#E4E1DA,0_4px_10px_-6px_oklch(0.15_0_0/0.06)] hover:border-[#6D9173] hover:bg-linear-to-r hover:from-[#F2F7F2] hover:to-[#FBF7F0] hover:-translate-y-0.5 hover:shadow-[0_4px_0_0_#A8BFA9,0_8px_16px_-6px_oklch(0.49_0.06_148/0.14)] active:translate-y-0.5 active:shadow-[0_1px_0_0_#E4E1DA] transition-all duration-150">
                <div class="flex items-center gap-3.5">
                    <span
                        class="w-10 h-10 rounded-xl bg-[#F3F1EC] group-hover:bg-linear-to-br group-hover:from-[#6D9173] group-hover:to-[#9FB28B] group-hover:text-white text-zinc-700 flex items-center justify-center transition shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                    </span>
                    <div>
                        <h4 class="text-sm font-semibold text-zinc-900">Catat Transaksi</h4>
                        <p class="typo-muted text-zinc-500 mt-0.5">Tambahkan pemasukan atau pengeluaran baru</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="w-4 h-4 text-zinc-400 group-hover:text-[#4E7254] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition">
                    <path d="M7 17 17 7" />
                    <path d="M7 7h10v10" />
                </svg>
            </a>

            {{-- Aksi 2: Kelola Kategori --}}
            <a href="#"
                class="group bg-white border border-[#E4E1DA] rounded-xl p-4 flex items-center justify-between shadow-[0_2px_0_0_#E4E1DA,0_4px_10px_-6px_oklch(0.15_0_0/0.06)] hover:border-[#6D9173] hover:bg-linear-to-r hover:from-[#F2F7F2] hover:to-[#FBF7F0] hover:-translate-y-0.5 hover:shadow-[0_4px_0_0_#A8BFA9,0_8px_16px_-6px_oklch(0.49_0.06_148/0.14)] active:translate-y-0.5 active:shadow-[0_1px_0_0_#E4E1DA] transition-all duration-150">
                <div class="flex items-center gap-3.5">
                    <span
                        class="w-10 h-10 rounded-xl bg-[#F3F1EC] group-hover:bg-linear-to-br group-hover:from-[#6D9173] group-hover:to-[#9FB28B] group-hover:text-white text-zinc-700 flex items-center justify-center transition shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                            <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z" />
                            <path d="M7 7h.01" />
                        </svg>
                    </span>
                    <div>
                        <h4 class="text-sm font-semibold text-zinc-900">Kelola Kategori</h4>
                        <p class="typo-muted text-zinc-500 mt-0.5">Atur kategori pemasukan dan pengeluaranmu</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="w-4 h-4 text-zinc-400 group-hover:text-[#4E7254] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition">
                    <path d="M7 17 17 7" />
                    <path d="M7 7h10v10" />
                </svg>
            </a>

        </div>
    </section>

@endsection
