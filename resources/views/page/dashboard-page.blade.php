@extends('components.layout')

@section('title', 'Dashboard - RUPIA')
@section('header-title', 'Dashboard Keuangan')

@section('content')

    {{-- 1. BARIS ATAS RINGKAS: TANGGAL HARI INI + FILTER PERIODE --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 min-w-0">
            <span class="inline-flex items-center gap-2 text-sm text-zinc-700">
                <span class="text-zinc-500 font-medium">Hari ini</span>
                <strong class="font-bold text-zinc-900 tabular-nums">{{ now()->translatedFormat('d M Y') }}</strong>
            </span>
            <span class="text-zinc-300 hidden sm:inline" aria-hidden="true">|</span>
            <span class="text-xs font-medium text-zinc-600 tabular-nums">
                Periode: {{ $labelPeriode }} ({{ $ringkasanKeuangan['jumlah_transaksi'] }} transaksi)
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0 relative" id="filter-periode-wrapper">
            <div class="inline-flex items-center rounded-xl border border-[#8A8478]/60 bg-white p-0.5"
                role="group" aria-label="Pilihan cepat periode">
                <a href="{{ route('dashboard', ['tgl_awal' => $presetTanggal['bulan_ini']['awal'], 'tgl_akhir' => $presetTanggal['bulan_ini']['akhir']]) }}"
                    @if ($presetTanggal['bulan_ini']['aktif']) aria-current="page" @endif
                    class="min-h-[44px] px-3.5 py-2 rounded-[10px] text-xs font-semibold transition-colors motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] inline-flex items-center {{ $presetTanggal['bulan_ini']['aktif'] ? 'bg-[#2F5239] text-white' : 'text-zinc-800 hover:bg-[#EEF3EE]' }}">
                    Bulan Ini
                </a>
                <a href="{{ route('dashboard', ['tgl_awal' => $presetTanggal['bulan_lalu']['awal'], 'tgl_akhir' => $presetTanggal['bulan_lalu']['akhir']]) }}"
                    @if ($presetTanggal['bulan_lalu']['aktif']) aria-current="page" @endif
                    class="min-h-[44px] px-3.5 py-2 rounded-[10px] text-xs font-semibold transition-colors motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] inline-flex items-center {{ $presetTanggal['bulan_lalu']['aktif'] ? 'bg-[#2F5239] text-white' : 'text-zinc-800 hover:bg-[#EEF3EE]' }}">
                    Bulan Lalu
                </a>
            </div>

            <div class="sm:relative">
                @php
                    $bukaDropdownTanggal = ! empty($filterError);
                @endphp
                <button type="button" id="btn-toggle-filter-tanggal"
                    aria-expanded="{{ $bukaDropdownTanggal ? 'true' : 'false' }}"
                    aria-controls="dropdown-filter-tanggal"
                    class="min-h-[44px] px-3.5 py-2 rounded-xl border text-xs font-semibold inline-flex items-center gap-1.5 transition-colors motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] cursor-pointer {{ $filterKustomAktif ? 'bg-[#2F5239] text-white border-[#2F5239]' : 'bg-white text-zinc-800 border-[#8A8478]/70 hover:bg-[#EEF3EE]' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 shrink-0"
                        aria-hidden="true">
                        <rect width="18" height="18" x="3" y="4" rx="2" />
                        <path d="M16 2v4" />
                        <path d="M8 2v4" />
                        <path d="M3 10h18" />
                    </svg>
                    <span>Pilih Tanggal</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 shrink-0"
                        aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div id="dropdown-filter-tanggal"
                    @class([
                        'left-0 right-0 sm:left-auto sm:right-0 sm:w-72 absolute top-full mt-2 z-30 rounded-2xl border border-[#D6D2C8] bg-[#FAF9F6] p-4 shadow-[0_12px_28px_-10px_oklch(0.24_0.02_165/0.22)]',
                        'hidden' => ! $bukaDropdownTanggal,
                    ])>
                    <p class="text-xs font-semibold text-zinc-900 mb-3">Rentang Tanggal Sendiri</p>
                    <form method="GET" action="{{ route('dashboard') }}" class="space-y-3">
                        <div>
                            <label for="filter-tgl-awal" class="block text-xs font-semibold text-zinc-700 mb-1">
                                Dari Tanggal
                            </label>
                            <input id="filter-tgl-awal" name="tgl_awal" type="date" required value="{{ $tglAwal }}"
                                class="w-full min-h-[44px] rounded-xl border border-[#8A8478] bg-white px-3 py-2 text-sm text-zinc-900 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-[#2F5239]">
                        </div>

                        <div>
                            <label for="filter-tgl-akhir" class="block text-xs font-semibold text-zinc-700 mb-1">
                                Sampai Tanggal
                            </label>
                            <input id="filter-tgl-akhir" name="tgl_akhir" type="date" required value="{{ $tglAkhir }}"
                                class="w-full min-h-[44px] rounded-xl border border-[#8A8478] bg-white px-3 py-2 text-sm text-zinc-900 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-[#2F5239]">
                        </div>

                        @if (! empty($filterError))
                            <p role="alert" class="text-xs font-medium text-[#7D3227]">
                                {{ $filterError }}
                            </p>
                        @endif

                        <div class="flex items-center gap-2 pt-1">
                            <button type="submit"
                                class="flex-1 min-h-[44px] px-4 py-2 rounded-xl bg-[#2F5239] text-white text-xs font-semibold hover:bg-[#24422C] active:bg-[#1E3A26] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none cursor-pointer">
                                Terapkan
                            </button>
                            @if ($filterKustomAktif)
                                <a href="{{ route('dashboard') }}"
                                    class="min-h-[44px] px-3.5 py-2 rounded-xl border border-[#8A8478] bg-white text-zinc-800 text-xs font-semibold hover:bg-[#F3F1EC] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] inline-flex items-center">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if (! empty($dbError))
        <div role="alert"
            class="mt-3 rounded-xl border border-[#D6A69E] bg-[#F9ECE9] px-4 py-2.5 text-xs font-medium text-[#6B2D25]">
            {{ $dbError }}
        </div>
    @endif

    {{-- 2. TIGA CARD STATISTIK UTAMA (FOKUS UTAMA DASHBOARD) --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-4">

        {{-- Card 1 (Kiri): Total Pemasukan --}}
        <div
            class="group bg-linear-to-br from-[#E2EFE4] to-[#C8DEC9] border border-[#B2CBB4] text-zinc-900 rounded-2xl p-6 flex flex-col justify-between relative overflow-hidden shadow-[0_4px_0_0_#9DBB9F,0_10px_20px_-8px_oklch(0.42_0.07_150/0.14)] hover:-translate-y-0.5 hover:shadow-[0_6px_0_0_#8EAEA0,0_14px_24px_-8px_oklch(0.42_0.07_150/0.18)] active:translate-y-0.5 active:shadow-[0_2px_0_0_#9DBB9F] transition-all duration-150 motion-reduce:transition-none">
            <div class="flex items-center justify-between gap-2">
                <span class="typo-eyebrow text-[#2F5239]">Total Pemasukan</span>
                <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-[#2F5239]/12 text-[#24422C] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"
                        aria-hidden="true">
                        <path d="M17 7 7 17" />
                        <path d="M17 17H7V7" />
                    </svg>
                    Income
                </span>
            </div>

            <div class="mt-5">
                <p
                    class="typo-amount-hero text-2xl sm:text-3xl font-extrabold tracking-tight tabular-nums text-[#1E3A26] leading-tight break-words">
                    Rp {{ number_format($ringkasanKeuangan['pemasukan'], 0, ',', '.') }}
                </p>
                <p class="typo-muted text-[#3D5C46] mt-1.5">
                    @if ($ringkasanKeuangan['jumlah_transaksi'] > 0)
                        Pemasukan periode terpilih
                    @else
                        Belum ada transaksi
                    @endif
                </p>
            </div>
        </div>

        {{-- Card 2 (Tengah): Total Pengeluaran --}}
        <div
            class="group bg-linear-to-br from-[#F6E2DF] to-[#E6C2BC] border border-[#D6A69E] text-zinc-900 rounded-2xl p-6 flex flex-col justify-between relative overflow-hidden shadow-[0_4px_0_0_#C49087,0_10px_20px_-8px_oklch(0.48_0.11_25/0.14)] hover:-translate-y-0.5 hover:shadow-[0_6px_0_0_#B67F76,0_14px_24px_-8px_oklch(0.48_0.11_25/0.18)] active:translate-y-0.5 active:shadow-[0_2px_0_0_#C49087] transition-all duration-150 motion-reduce:transition-none">
            <div class="flex items-center justify-between gap-2">
                <span class="typo-eyebrow text-[#7D3227]">Total Pengeluaran</span>
                <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-[#7D3227]/12 text-[#66241A] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"
                        aria-hidden="true">
                        <path d="M7 17 17 7" />
                        <path d="M7 7h10v10" />
                    </svg>
                    Expense
                </span>
            </div>

            <div class="mt-5">
                <p
                    class="typo-amount-hero text-2xl sm:text-3xl font-extrabold tracking-tight tabular-nums text-[#5C1E15] leading-tight break-words">
                    Rp {{ number_format($ringkasanKeuangan['pengeluaran'], 0, ',', '.') }}
                </p>
                <p class="typo-muted text-[#6E3E37] mt-1.5">
                    @if ($ringkasanKeuangan['jumlah_transaksi'] > 0)
                        Pengeluaran periode terpilih
                    @else
                        Belum ada transaksi
                    @endif
                </p>
            </div>
        </div>

        {{-- Card 3 (Kanan): Sisa Saldo --}}
        @php
            $saldoNegatif = $ringkasanKeuangan['sisa_saldo'] < 0;
        @endphp
        <div
            class="group bg-linear-to-br from-[#3B5E7C] via-[#4C7394] to-[#658EAD] border border-[#496F8F] text-white rounded-2xl p-6 flex flex-col justify-between relative overflow-hidden shadow-[0_5px_0_0_#294359,0_12px_22px_-8px_oklch(0.38_0.07_240/0.24)] hover:-translate-y-0.5 hover:shadow-[0_7px_0_0_#21374A,0_16px_26px_-8px_oklch(0.38_0.07_240/0.30)] active:translate-y-0.5 active:shadow-[0_2px_0_0_#294359] transition-all duration-150 motion-reduce:transition-none">
            <div class="flex items-center justify-between gap-2 relative z-10">
                <span class="typo-eyebrow text-white/90">Sisa Saldo</span>
                <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-white/15 text-white shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"
                        aria-hidden="true">
                        <path
                            d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                    </svg>
                    Balance
                </span>
            </div>

            <div class="mt-5 relative z-10">
                <p
                    class="typo-amount-hero text-2xl sm:text-3xl font-extrabold tracking-tight tabular-nums text-white leading-tight break-words">
                    {{ $saldoNegatif ? '-Rp ' : 'Rp ' }}{{ number_format(abs($ringkasanKeuangan['sisa_saldo']), 0, ',', '.') }}
                </p>
                <p class="typo-muted text-white/90 mt-1.5">
                    @if ($saldoNegatif)
                        Defisit periode terpilih
                    @else
                        Saldo bersih periode terpilih
                    @endif
                </p>
            </div>
        </div>

    </section>

    {{-- 3. GRID UTAMA ATAS (KIRI: DREAM SAVINGS | KANAN: MONTHLY BUDGET DIPERBESAR) --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6 items-start">

        {{-- KOLOM KIRI (6 KOLOM): AKSES CEPAT KECIL + TABUNGAN UNTUK MERAIH IMPIAN --}}
        <div class="lg:col-span-6 flex flex-col gap-3 min-w-0">

            {{-- Akses Cepat Mini (Tepat di atas Dream Savings) --}}
            <nav aria-label="Akses cepat" class="flex flex-wrap items-center gap-2">
                <span class="typo-eyebrow text-[#4E7254] mr-1 shrink-0">Akses Cepat</span>

                <a href="{{ route('transaksi.index', ['tambah' => 1]) }}"
                    class="min-h-[44px] sm:min-h-[36px] px-3 py-1.5 rounded-lg bg-white border border-[#E4E1DA] inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-900 hover:border-[#4E7254] hover:bg-[#EEF3EE] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                        class="w-3.5 h-3.5 text-[#2F5239] shrink-0" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Catat</span>
                </a>

                <a href="{{ route('laporan.index') }}"
                    class="min-h-[44px] sm:min-h-[36px] px-3 py-1.5 rounded-lg bg-white border border-[#E4E1DA] inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-900 hover:border-[#4E7254] hover:bg-[#EEF3EE] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                        class="w-3.5 h-3.5 text-[#2F5239] shrink-0" aria-hidden="true">
                        <path d="M3 3v18h18" />
                        <path d="M7 16v-4" />
                        <path d="M12 16V8" />
                        <path d="M17 16v-6" />
                    </svg>
                    <span>Laporan</span>
                </a>

                {{-- TODO: hubungkan ke halaman kelola kategori saat route kategori tersedia --}}
                <span aria-disabled="true"
                    class="min-h-[44px] sm:min-h-[36px] px-3 py-1.5 rounded-lg bg-[#F3F1EC] border border-dashed border-[#D6D2C8] inline-flex items-center gap-1.5 text-xs font-medium text-zinc-600 cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="w-3.5 h-3.5 text-zinc-500 shrink-0" aria-hidden="true">
                        <path
                            d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z" />
                        <path d="M7 7h.01" />
                    </svg>
                    <span>Kategori</span>
                    <span class="text-[10px] font-medium text-zinc-500">(Segera)</span>
                </span>
            </nav>

            @php
                $daftarImpian = $daftarImpian ?? [];
                $ringkasanImpian = $ringkasanImpian ?? [
                    'total_target' => 0,
                    'total_terkumpul' => 0,
                    'sisa_total' => 0,
                    'persen_total' => 0,
                    'jumlah_target' => 0,
                    'jumlah_tercapai' => 0,
                ];
                $bukaFormTambah = session('tabungan_form') === 'tambah'
                    || $errors->hasAny(['nama', 'target', 'setoran_awal', 'tenggat']);
                $setorErrorId = session('setor_target_id');
            @endphp

            <section aria-labelledby="heading-tabungan-impian"
                class="bg-[#FAF9F6] border border-[#E4E1DA] rounded-2xl p-4 sm:p-6 shadow-[0_6px_16px_-8px_oklch(0.24_0.02_165/0.08)]">

                {{-- Header Bagian --}}
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="typo-eyebrow text-[#4E7254]">Dream Savings</p>
                        <h3 id="heading-tabungan-impian" class="typo-section-title mt-0.5 text-zinc-900">
                            Tabungan untuk Meraih Impian
                        </h3>
                        <p class="typo-muted text-zinc-600 mt-1">
                            Tetapkan tujuan, pantau progres nominal, dan tambah setoran secara bertahap.
                        </p>
                    </div>

                    <button type="button" id="btn-toggle-tambah-impian"
                        aria-expanded="{{ $bukaFormTambah ? 'true' : 'false' }}"
                        aria-controls="panel-tambah-impian"
                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl bg-[#2F5239] text-white text-sm font-semibold hover:bg-[#24422C] active:bg-[#1E3A26] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none cursor-pointer shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"
                            aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                        <span>Tambah Impian</span>
                    </button>
                </div>

                {{-- Notifikasi Sukses / Gagal --}}
                @if (session('status'))
                    <div role="status" data-flash-banner
                        class="mt-4 flex items-start justify-between gap-3 rounded-xl border border-[#B2CBB4] bg-[#EEF3EE] px-4 py-3 text-sm font-medium text-[#2F5239]">
                        <span>{{ session('status') }}</span>
                        <button type="button" data-dismiss-flash aria-label="Tutup pesan status"
                            class="min-w-[32px] min-h-[32px] -my-1 -mr-1 inline-flex items-center justify-center rounded-lg text-[#2F5239] hover:bg-[#DCE7DD] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] cursor-pointer shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"
                                aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" data-flash-banner
                        class="mt-4 flex items-start justify-between gap-3 rounded-xl border border-[#D6A69E] bg-[#F9ECE9] px-4 py-3 text-sm font-medium text-[#6B2D25]">
                        <span>{{ session('error') }}</span>
                        <button type="button" data-dismiss-flash aria-label="Tutup pesan kesalahan"
                            class="min-w-[32px] min-h-[32px] -my-1 -mr-1 inline-flex items-center justify-center rounded-lg text-[#6B2D25] hover:bg-[#F0D8D3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6B2D25] cursor-pointer shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"
                                aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                {{-- Form Tambah Target Impian --}}
                <div id="panel-tambah-impian" @class(['mt-5 border-t border-[#E4E1DA] pt-5', 'hidden' => ! $bukaFormTambah])>
                    <form method="POST" action="{{ route('dashboard.tabungan.store') }}" class="space-y-4" data-submit-loading>
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="impian-nama" class="block text-sm font-semibold text-zinc-900 mb-1.5">
                                    Nama Impian
                                </label>
                                <input id="impian-nama" name="nama" type="text" required maxlength="80"
                                    value="{{ old('nama') }}"
                                    placeholder="Misal: Laptop kuliah, Dana darurat"
                                    aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}"
                                    @if ($errors->has('nama')) aria-describedby="error-impian-nama" @endif
                                    class="w-full min-h-[44px] rounded-xl border {{ $errors->has('nama') ? 'border-[#7D3227]' : 'border-[#8A8478]' }} bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-500 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-[#2F5239]">
                                @error('nama')
                                    <p id="error-impian-nama" class="mt-1.5 text-xs font-medium text-[#7D3227]">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="impian-target" class="block text-sm font-semibold text-zinc-900 mb-1.5">
                                    Target Nominal (Rp)
                                </label>
                                <input id="impian-target" name="target" type="text" inputmode="numeric" required
                                    value="{{ old('target') }}"
                                    placeholder="Misal: 5.000.000"
                                    data-rupiah-input
                                    aria-invalid="{{ $errors->has('target') ? 'true' : 'false' }}"
                                    @if ($errors->has('target')) aria-describedby="error-impian-target" @endif
                                    class="w-full min-h-[44px] rounded-xl border {{ $errors->has('target') ? 'border-[#7D3227]' : 'border-[#8A8478]' }} bg-white px-3.5 py-2.5 text-sm text-zinc-900 tabular-nums placeholder:text-zinc-500 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-[#2F5239]">
                                @error('target')
                                    <p id="error-impian-target" class="mt-1.5 text-xs font-medium text-[#7D3227]">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="impian-awal" class="block text-sm font-semibold text-zinc-900 mb-1.5">
                                    Setoran Awal (Rp, opsional)
                                </label>
                                <input id="impian-awal" name="setoran_awal" type="text" inputmode="numeric"
                                    value="{{ old('setoran_awal') }}"
                                    placeholder="0"
                                    data-rupiah-input
                                    aria-invalid="{{ $errors->has('setoran_awal') ? 'true' : 'false' }}"
                                    @if ($errors->has('setoran_awal')) aria-describedby="error-impian-awal" @endif
                                    class="w-full min-h-[44px] rounded-xl border {{ $errors->has('setoran_awal') ? 'border-[#7D3227]' : 'border-[#8A8478]' }} bg-white px-3.5 py-2.5 text-sm text-zinc-900 tabular-nums placeholder:text-zinc-500 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-[#2F5239]">
                                @error('setoran_awal')
                                    <p id="error-impian-awal" class="mt-1.5 text-xs font-medium text-[#7D3227]">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="impian-tenggat" class="block text-sm font-semibold text-zinc-900 mb-1.5">
                                    Target Tanggal Tercapai (opsional)
                                </label>
                                <input id="impian-tenggat" name="tenggat" type="date"
                                    value="{{ old('tenggat') }}"
                                    aria-invalid="{{ $errors->has('tenggat') ? 'true' : 'false' }}"
                                    @if ($errors->has('tenggat')) aria-describedby="error-impian-tenggat" @endif
                                    class="w-full sm:max-w-xs min-h-[44px] rounded-xl border {{ $errors->has('tenggat') ? 'border-[#7D3227]' : 'border-[#8A8478]' }} bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-[#2F5239]">
                                @error('tenggat')
                                    <p id="error-impian-tenggat" class="mt-1.5 text-xs font-medium text-[#7D3227]">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <button type="submit" data-loading-text="Menyimpan..."
                                class="min-h-[44px] px-5 py-2.5 rounded-xl bg-[#2F5239] text-white text-sm font-semibold hover:bg-[#24422C] active:bg-[#1E3A26] disabled:opacity-60 disabled:cursor-not-allowed focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none cursor-pointer">
                                Simpan Impian
                            </button>
                            <button type="button" id="btn-batal-tambah-impian"
                                class="min-h-[44px] px-4 py-2.5 rounded-xl border border-[#8A8478] bg-white text-zinc-800 text-sm font-semibold hover:bg-[#F3F1EC] active:bg-[#E8E4DC] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none cursor-pointer">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>

                @if (count($daftarImpian) === 0)
                    {{-- Empty State --}}
                    <div class="mt-6 border-t border-dashed border-[#D6D2C8] pt-8 pb-4 text-center">
                        <div class="w-11 h-11 mx-auto rounded-xl bg-[#EEF3EE] text-[#2F5239] flex items-center justify-center mb-3"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                                <path d="M19 5c-1.5 0-2.8 1.4-3 2-3.5-1.5-11-.3-11 5 0 1.8 0 3 2 4.5V20h4v-2h3v2h4v-4c1-.5 1.7-1 2-2h2v-4h-2c0-1-.5-1.5-1-2V5Z" />
                                <path d="M2 9.1C1.2 9.8.5 10.6.5 12c0 1.4.7 2.2 1.5 2.9" />
                                <path d="M16 11h.01" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-zinc-900">Belum ada target tabungan impian</p>
                        <p class="typo-muted text-zinc-600 mt-1 max-w-md mx-auto leading-relaxed">
                            Tambahkan satu tujuan lewat tombol Tambah Impian di atas, lalu catat setoranmu agar progres
                            tabungan terhitung otomatis.
                        </p>
                    </div>
                @else
                    {{-- Ringkasan Total Tabungan --}}
                    <div class="mt-6 border-t border-b border-[#E4E1DA] py-5">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                            <div>
                                <p class="typo-muted text-zinc-600">Total terkumpul dari {{ $ringkasanImpian['jumlah_target'] }} impian</p>
                                <p class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight tabular-nums text-[#2F5239]">
                                    Rp {{ number_format($ringkasanImpian['total_terkumpul'], 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="sm:text-right">
                                <p class="text-sm font-semibold text-zinc-900 tabular-nums">
                                    {{ $ringkasanImpian['persen_total'] }}% tercapai
                                </p>
                                <p class="typo-muted text-zinc-600 mt-0.5 tabular-nums">
                                    Target Rp {{ number_format($ringkasanImpian['total_target'], 0, ',', '.') }}
                                    @if ($ringkasanImpian['jumlah_tercapai'] > 0)
                                        ({{ $ringkasanImpian['jumlah_tercapai'] }} selesai)
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="mt-3.5 w-full h-3 rounded-full bg-[#E8E4DC] overflow-hidden"
                            role="progressbar"
                            aria-label="Progres total seluruh tabungan impian"
                            aria-valuenow="{{ $ringkasanImpian['persen_total'] }}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                            <div class="h-full rounded-full {{ $ringkasanImpian['persen_total'] >= 100 ? 'bg-[#3B5E7C]' : 'bg-[#2F5239]' }} transition-all duration-300 motion-reduce:transition-none"
                                style="width: {{ $ringkasanImpian['persen_total'] }}%"></div>
                        </div>
                    </div>

                    {{-- Daftar Target Impian (Flat Divider Rows, Tanpa Nested Box) --}}
                    <ul class="divide-y divide-[#E4E1DA]" aria-label="Daftar target tabungan impian">
                        @foreach ($daftarImpian as $impian)
                            @php
                                $target = (int) ($impian['target'] ?? 0);
                                $terkumpul = (int) ($impian['terkumpul'] ?? 0);
                                $sisa = max(0, $target - $terkumpul);
                                $persen = $target > 0 ? (int) min(100, round(($terkumpul / $target) * 100)) : 0;
                                $tercapai = $target > 0 && $terkumpul >= $target;
                                $bukaSetor = $setorErrorId === $impian['id'] && $errors->has('nominal_setor');
                                $panelSetorId = 'panel-setor-' . $impian['id'];
                                $inputSetorId = 'input-setor-' . $impian['id'];
                                $labelTenggat = null;
                                if (! empty($impian['tenggat'])) {
                                    $labelTenggat = \Carbon\Carbon::parse($impian['tenggat'])->translatedFormat('d M Y');
                                }
                            @endphp

                            <li class="py-5 first:pt-5 last:pb-1">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="text-base font-semibold text-zinc-900 break-words">
                                                {{ $impian['nama'] }}
                                            </h4>
                                            @if ($tercapai)
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#3B5E7C] text-white">
                                                    Tercapai
                                                </span>
                                            @endif
                                        </div>
                                        <p class="typo-muted text-zinc-600 mt-1 tabular-nums">
                                            @if ($tercapai)
                                                Target Rp {{ number_format($target, 0, ',', '.') }} telah terpenuhi.
                                            @else
                                                Kurang Rp {{ number_format($sisa, 0, ',', '.') }} lagi dari target Rp {{ number_format($target, 0, ',', '.') }}.
                                            @endif
                                            @if ($labelTenggat)
                                                Target tanggal: {{ $labelTenggat }}.
                                            @endif
                                        </p>
                                    </div>

                                    <div class="sm:text-right shrink-0">
                                        <p class="text-base font-bold tabular-nums {{ $tercapai ? 'text-[#3B5E7C]' : 'text-[#2F5239]' }}">
                                            Rp {{ number_format($terkumpul, 0, ',', '.') }}
                                        </p>
                                        <p class="typo-muted text-zinc-600 tabular-nums mt-0.5">{{ $persen }}%</p>
                                    </div>
                                </div>

                                <div class="mt-3 w-full h-2.5 rounded-full bg-[#E8E4DC] overflow-hidden"
                                    role="progressbar"
                                    aria-label="Progres tabungan {{ $impian['nama'] }}"
                                    aria-valuenow="{{ $persen }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                    <div class="h-full rounded-full {{ $tercapai ? 'bg-[#3B5E7C]' : 'bg-[#4E7254]' }} transition-all duration-300 motion-reduce:transition-none"
                                        style="width: {{ $persen }}%"></div>
                                </div>

                                <div class="mt-3.5 flex flex-wrap items-center gap-2.5">
                                    <button type="button"
                                        data-toggle-setor="{{ $panelSetorId }}"
                                        aria-expanded="{{ $bukaSetor ? 'true' : 'false' }}"
                                        aria-controls="{{ $panelSetorId }}"
                                        class="min-h-[44px] px-4 py-2 rounded-xl border border-[#4E7254] bg-[#EEF3EE] text-[#2F5239] text-sm font-semibold hover:bg-[#DCE7DD] active:bg-[#CADACA] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none cursor-pointer">
                                        Tambah Setoran
                                    </button>

                                    <form method="POST" action="{{ route('dashboard.tabungan.destroy', $impian['id']) }}"
                                        data-confirm-delete="{{ $impian['nama'] }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="min-h-[44px] px-4 py-2 rounded-xl border border-transparent text-[#7D3227] text-sm font-semibold hover:bg-[#F9ECE9] hover:border-[#D6A69E] active:bg-[#F0D8D3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#7D3227] transition-colors motion-reduce:transition-none cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>

                                {{-- Form Setor Inline --}}
                                <div id="{{ $panelSetorId }}" @class(['mt-3.5 pt-3.5 border-t border-dashed border-[#D6D2C8]', 'hidden' => ! $bukaSetor])>
                                    <form method="POST" action="{{ route('dashboard.tabungan.setor', $impian['id']) }}"
                                        class="flex flex-col sm:flex-row sm:items-end gap-3" data-submit-loading>
                                        @csrf
                                        @method('PATCH')
                                        <div class="flex-1 min-w-0">
                                            <label for="{{ $inputSetorId }}" class="block text-sm font-semibold text-zinc-900 mb-1">
                                                Nominal Setoran untuk {{ $impian['nama'] }} (Rp)
                                            </label>
                                            <input id="{{ $inputSetorId }}" name="nominal_setor" type="text"
                                                inputmode="numeric" required
                                                value="{{ $bukaSetor ? old('nominal_setor') : '' }}"
                                                placeholder="Misal: 250.000"
                                                data-rupiah-input
                                                aria-invalid="{{ $bukaSetor ? 'true' : 'false' }}"
                                                @if ($bukaSetor) aria-describedby="error-{{ $inputSetorId }}" @endif
                                                class="w-full min-h-[44px] rounded-xl border {{ $bukaSetor ? 'border-[#7D3227]' : 'border-[#8A8478]' }} bg-white px-3.5 py-2.5 text-sm text-zinc-900 tabular-nums placeholder:text-zinc-500 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-[#2F5239]">
                                            @if ($bukaSetor)
                                                @error('nominal_setor')
                                                    <p id="error-{{ $inputSetorId }}" class="mt-1.5 text-xs font-medium text-[#7D3227]">
                                                        {{ $message }}
                                                    </p>
                                                @enderror
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-2 shrink-0">
                                            <button type="submit" data-loading-text="Menyimpan..."
                                                class="min-h-[44px] px-4 py-2.5 rounded-xl bg-[#2F5239] text-white text-sm font-semibold hover:bg-[#24422C] active:bg-[#1E3A26] disabled:opacity-60 disabled:cursor-not-allowed focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none cursor-pointer">
                                                Simpan Setoran
                                            </button>
                                            <button type="button" data-close-setor="{{ $panelSetorId }}"
                                                class="min-h-[44px] px-3.5 py-2.5 rounded-xl border border-[#8A8478] bg-white text-zinc-800 text-sm font-semibold hover:bg-[#F3F1EC] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2F5239] transition-colors motion-reduce:transition-none cursor-pointer">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <p class="mt-5 pt-4 border-t border-[#E4E1DA] text-xs text-zinc-600">
                    Catatan: daftar tabungan impian ini disimpan pada sesi aktif saat ini.
                </p>
            </section>

        </div>

        {{-- KOLOM KANAN (6 KOLOM): MONTHLY BUDGET (DIPERBESAR & BERDASARKAN RUMUS PEMASUKAN) --}}
        <div class="lg:col-span-6 flex flex-col gap-6 min-w-0">

            <section aria-labelledby="heading-monthly-budget"
                class="bg-[#FAF9F6] border border-[#E4E1DA] rounded-2xl p-4 sm:p-6 shadow-[0_6px_16px_-8px_oklch(0.24_0.02_165/0.08)]">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="typo-eyebrow text-[#4E7254]">Monthly Budget</p>
                        <h3 id="heading-monthly-budget" class="typo-section-title mt-0.5 text-zinc-900">
                            Alokasi Anggaran Periode Ini
                        </h3>
                        <p class="typo-muted text-zinc-600 mt-1">
                            Dihitung otomatis dari total pemasukan periode terpilih ({{ $labelPeriode }}).
                        </p>
                    </div>
                    <span
                        class="text-sm font-bold tabular-nums shrink-0 px-3 py-1 rounded-full {{ $anggaran['melebihi_pemasukan'] ? 'bg-[#F9ECE9] text-[#7D3227]' : 'bg-[#EEF3EE] text-[#2F5239]' }}">
                        {{ $anggaran['persen_terpakai'] }}% terpakai
                    </span>
                </div>

                {{-- Dasar Pemasukan & Progres Pengeluaran --}}
                <div class="mt-5 pt-4 border-t border-[#E4E1DA]">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <span class="text-xs font-semibold text-zinc-700">Dasar Pemasukan (Gaji &amp; Pemasukan Lain)</span>
                        <span class="text-lg sm:text-xl font-bold tabular-nums text-[#2F5239]">
                            Rp {{ number_format($anggaran['dasar_pemasukan'], 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="mt-3 w-full h-3 rounded-full bg-[#E8E4DC] overflow-hidden"
                        role="progressbar"
                        aria-label="Persentase pengeluaran terhadap pemasukan periode terpilih"
                        aria-valuenow="{{ $anggaran['persen_bar'] }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                        <div class="h-full rounded-full {{ $anggaran['melebihi_pemasukan'] ? 'bg-[#7D3227]' : 'bg-[#4E7254]' }} transition-all duration-300 motion-reduce:transition-none"
                            style="width: {{ $anggaran['persen_bar'] }}%"></div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-zinc-600 mt-2.5 tabular-nums">
                        <span>Terpakai: <strong class="text-zinc-900">Rp {{ number_format($ringkasanKeuangan['pengeluaran'], 0, ',', '.') }}</strong></span>
                        <span>Batas Pemasukan: <strong class="text-zinc-900">Rp {{ number_format($anggaran['dasar_pemasukan'], 0, ',', '.') }}</strong></span>
                    </div>

                    @if ($anggaran['melebihi_pemasukan'])
                        <p class="mt-2.5 text-xs font-semibold text-[#7D3227]">
                            Perhatian: total pengeluaran pada periode ini melebihi pemasukan.
                        </p>
                    @endif
                </div>

                @if ($anggaran['dasar_pemasukan'] <= 0)
                    <div class="mt-5 pt-5 border-t border-dashed border-[#D6D2C8]">
                        <p class="text-sm font-semibold text-zinc-900">Belum ada pemasukan untuk dihitung</p>
                        <p class="typo-muted text-zinc-600 mt-1 leading-relaxed">
                            Catat pemasukan di menu Transaksi atau ubah filter tanggal ke periode yang memiliki pemasukan
                            agar rincian anggaran terisi otomatis.
                        </p>
                    </div>
                @endif

                {{-- Rincian Rumus Alokasi (90% Total) --}}
                <div class="mt-5 pt-4 border-t border-[#E4E1DA]">
                    <p class="text-xs font-semibold text-zinc-700 mb-2">Rincian Alokasi dari Pemasukan</p>

                    <ul class="divide-y divide-[#E4E1DA]" aria-label="Rincian alokasi anggaran">
                        <li class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-zinc-900">Uang Makan dan Minum</p>
                                <p class="typo-muted text-zinc-600 mt-0.5 tabular-nums">Rumus: pemasukan × 0,4 (40%)</p>
                            </div>
                            <p class="text-sm sm:text-base font-bold tabular-nums text-zinc-900 shrink-0">
                                Rp {{ number_format($anggaran['makan_minum'], 0, ',', '.') }}
                            </p>
                        </li>

                        <li class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-zinc-900">Uang Transportasi atau Kuota</p>
                                <p class="typo-muted text-zinc-600 mt-0.5 tabular-nums">Rumus: pemasukan × 0,2 (20%)</p>
                            </div>
                            <p class="text-sm sm:text-base font-bold tabular-nums text-zinc-900 shrink-0">
                                Rp {{ number_format($anggaran['transportasi_kuota'], 0, ',', '.') }}
                            </p>
                        </li>

                        <li class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-zinc-900">Tabungan</p>
                                <p class="typo-muted text-zinc-600 mt-0.5 tabular-nums">Rumus: pemasukan × 0,2 (20%)</p>
                            </div>
                            <p class="text-sm sm:text-base font-bold tabular-nums text-[#2F5239] shrink-0">
                                Rp {{ number_format($anggaran['tabungan'], 0, ',', '.') }}
                            </p>
                        </li>

                        <li class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-zinc-900">Uang Darurat</p>
                                <p class="typo-muted text-zinc-600 mt-0.5 tabular-nums">Rumus: pemasukan × 0,1 (10%)</p>
                            </div>
                            <p class="text-sm sm:text-base font-bold tabular-nums text-[#2F5239] shrink-0">
                                Rp {{ number_format($anggaran['uang_darurat'], 0, ',', '.') }}
                            </p>
                        </li>
                    </ul>

                    <div class="mt-3 rounded-xl bg-[#F3F1EC] px-4 py-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-medium text-zinc-700">Total alokasi wajib (90%)</span>
                        <span class="font-bold text-zinc-900 tabular-nums">
                            Rp {{ number_format($anggaran['total_alokasi'], 0, ',', '.') }}
                            @if ($anggaran['dasar_pemasukan'] > 0)
                                <span class="font-normal text-zinc-600">
                                    (sisa fleksibel 10%: Rp {{ number_format($anggaran['sisa_fleksibel'], 0, ',', '.') }})
                                </span>
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Target Pemasukan (Terpisah dari Alokasi Belanja) --}}
                <div class="mt-4 rounded-xl bg-[#EDF3F8] border border-[#C6D8E7] px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-[#2B4C67]">Target Pemasukan</p>
                        <p class="typo-muted text-[#2B4C67] mt-0.5 tabular-nums">Rumus: pemasukan × 2 (200%)</p>
                    </div>
                    <p class="text-lg sm:text-xl font-extrabold tabular-nums text-[#2B4C67] shrink-0">
                        Rp {{ number_format($anggaran['target_pemasukan'], 0, ',', '.') }}
                    </p>
                </div>
            </section>

        </div>

    </section>

@endsection

@section('scripts')
    <script>
        (function () {
            const toggleFilter = document.getElementById('btn-toggle-filter-tanggal');
            const dropdownFilter = document.getElementById('dropdown-filter-tanggal');
            const filterWrapper = document.getElementById('filter-periode-wrapper');

            function setFilterOpen(open, restoreFocus) {
                if (!toggleFilter || !dropdownFilter) return;
                dropdownFilter.classList.toggle('hidden', !open);
                toggleFilter.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) {
                    const tglAwal = document.getElementById('filter-tgl-awal');
                    if (tglAwal) tglAwal.focus();
                } else if (restoreFocus) {
                    toggleFilter.focus();
                }
            }

            if (toggleFilter && dropdownFilter) {
                toggleFilter.addEventListener('click', function () {
                    setFilterOpen(dropdownFilter.classList.contains('hidden'), false);
                });

                document.addEventListener('click', function (event) {
                    if (dropdownFilter.classList.contains('hidden')) return;
                    if (filterWrapper && !filterWrapper.contains(event.target)) {
                        setFilterOpen(false, false);
                    }
                });
            }

            const toggleTambah = document.getElementById('btn-toggle-tambah-impian');
            const panelTambah = document.getElementById('panel-tambah-impian');
            const batalTambah = document.getElementById('btn-batal-tambah-impian');
            const inputNama = document.getElementById('impian-nama');

            function setTambahOpen(open) {
                if (!toggleTambah || !panelTambah) return;
                panelTambah.classList.toggle('hidden', !open);
                toggleTambah.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open && inputNama) {
                    inputNama.focus();
                } else if (!open) {
                    toggleTambah.focus();
                }
            }

            if (toggleTambah && panelTambah) {
                toggleTambah.addEventListener('click', function () {
                    const isHidden = panelTambah.classList.contains('hidden');
                    setTambahOpen(isHidden);
                });
            }

            if (batalTambah) {
                batalTambah.addEventListener('click', function () {
                    setTambahOpen(false);
                });
            }

            document.querySelectorAll('[data-toggle-setor]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const panelId = button.getAttribute('data-toggle-setor');
                    const panel = document.getElementById(panelId);
                    if (!panel) return;
                    const isOpening = panel.classList.contains('hidden');
                    panel.classList.toggle('hidden', !isOpening);
                    button.setAttribute('aria-expanded', isOpening ? 'true' : 'false');
                    if (isOpening) {
                        const input = panel.querySelector('input[name="nominal_setor"]');
                        if (input) input.focus();
                    }
                });
            });

            document.querySelectorAll('[data-close-setor]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const panelId = button.getAttribute('data-close-setor');
                    const panel = document.getElementById(panelId);
                    const trigger = document.querySelector('[data-toggle-setor="' + panelId + '"]');
                    if (panel) panel.classList.add('hidden');
                    if (trigger) {
                        trigger.setAttribute('aria-expanded', 'false');
                        trigger.focus();
                    }
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key !== 'Escape') return;

                if (dropdownFilter && !dropdownFilter.classList.contains('hidden')) {
                    setFilterOpen(false, true);
                    return;
                }

                document.querySelectorAll('[id^="panel-setor-"]:not(.hidden)').forEach(function (panel) {
                    panel.classList.add('hidden');
                    const trigger = document.querySelector('[data-toggle-setor="' + panel.id + '"]');
                    if (trigger) {
                        trigger.setAttribute('aria-expanded', 'false');
                        trigger.focus();
                    }
                });

                if (panelTambah && !panelTambah.classList.contains('hidden')) {
                    setTambahOpen(false);
                }
            });

            document.querySelectorAll('[data-dismiss-flash]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const banner = button.closest('[data-flash-banner]');
                    if (banner) banner.remove();
                });
            });

            document.querySelectorAll('[data-rupiah-input]').forEach(function (input) {
                input.addEventListener('input', function () {
                    const digits = input.value.replace(/\D+/g, '');
                    if (!digits) {
                        input.value = '';
                        return;
                    }
                    input.value = new Intl.NumberFormat('id-ID').format(Number(digits));
                });
            });

            document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    const nama = form.getAttribute('data-confirm-delete') || 'impian ini';
                    if (!window.confirm('Hapus target tabungan "' + nama + '"?')) {
                        event.preventDefault();
                    }
                });
            });

            document.querySelectorAll('form[data-submit-loading]').forEach(function (form) {
                form.addEventListener('submit', function () {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (!submitBtn || submitBtn.disabled) return;
                    const loadingText = submitBtn.getAttribute('data-loading-text');
                    submitBtn.disabled = true;
                    if (loadingText) submitBtn.textContent = loadingText;
                });
            });
        })();
    </script>
@endsection
