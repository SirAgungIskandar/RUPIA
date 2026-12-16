@extends('components.layout')

@section('title', 'Manajemen Transaksi - RUPIA')
@section('header-title', 'Manajemen Transaksi')

@section('content')
    {{-- NOTIFIKASI STATUS --}}
    @if (session('status'))
        <div id="alertStatus"
            class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-emerald-600 shrink-0">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
            <button type="button" onclick="document.getElementById('alertStatus').remove()"
                class="text-emerald-600 hover:text-emerald-900 text-xs font-bold">✕</button>
        </div>
    @endif

    {{-- banner --}}
    <section class="overflow-hidden rounded-3xl bg-zinc-950 text-white">
        <div class="flex flex-col gap-6 px-6 py-8 sm:px-8 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.2em] text-rose-400">Modul Transaksi Terpadu</p>
                <h2 class="max-w-2xl text-2xl font-extrabold leading-tight sm:text-3xl">
                    Manajemen Arus Kas & Riwayat Transaksi
                </h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-300">
                    Pantau aliran modal masuk dan keluar secara granular dengan presisi tinggi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('transaksi.index', array_merge(request()->query(), ['export' => 'csv'])) }}"
                    class="inline-flex items-center gap-2 rounded-2xl border border-white/15 bg-white/5 px-4 py-2.5 text-xs font-semibold text-zinc-200 hover:bg-white/10 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" x2="12" y1="15" y2="3" />
                    </svg>
                    <span>Export Excel/CSV</span>
                </a>

                <button type="button" onclick="bukaModalTransaksi()"
                    class="inline-flex items-center gap-2 rounded-2xl bg-rose-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-rose-500/20 hover:bg-rose-600 transition cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M8 12h8" />
                        <path d="M12 8v8" />
                    </svg>
                    <span>Tambah Transaksi Baru</span>
                </button>
            </div>
        </div>
    </section>

    {{-- ringkassan statistik --}}
    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {{-- pemasukan --}}
        <article class="rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-zinc-400">Pemasukan</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                        <polyline points="16 7 22 7 22 13" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-emerald-600">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</p>
            <p class="mt-1.5 text-xs text-zinc-500">Total arus kas masuk periode ini</p>
        </article>

        {{-- pengeluaran --}}
        <article class="rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-zinc-400">Pengeluaran</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                        <polyline points="16 17 22 17 22 11" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-rose-600">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
            <p class="mt-1.5 text-xs text-zinc-500">Total belanja & beban periode ini</p>
        </article>

        {{-- sisa --}}
        <article class="rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm sm:col span-2 lg:col-span 1">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-zinc-400">Sisa Kas</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-zinc-950 test-rose-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4>
                        <path d="M17 14h.01" />
                        <path d="M7 7h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-extrabold {{ $sisaKas >= 0 ? 'text-zinc-900' : 'text-rose-600' }}">
            {{ ($sisaKas >= 0 ? 'Rp ' : '-Rp ') . number_format(abs($sisaKas), 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-xs text-zinc-500">
                {{ $sisaKas >= 0 ? 'Sisa dana setelah dikurangi pengeluaran' : 'Pengeluaran melebihi pemasukan (defisit)' }}
            </p>
        </article>
    </section>

    {{-- filtering --}}
    <section class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold uppercase tracking-[0.15em] text-rose-500">Filter</span>
                <span class="rounded-full bg-zinc-950 px-2.5 py-0.5 text-[10px] font-bold text-rose-400">PERIODE</span>
            </div>

            <div class="flex flex-wrap gap-1.5 text-xs font-semibold">
                <a href="{{ route('transaksi.index', ['tgl_awal' => date('Y-m-d'), 'tgl_akhir' => date('Y-m-d')]) }}"
                    class="rounded-full px-3 py-1.5 border transition {{ ($tglAwal === date('Y-m-d') && $tglAkhir === date('Y-m-d')) ? 'bg-zinc-950 text-rose-400 border-zinc-950' : 'bg-zinc-50 text-zinc-600 border-zinc-200 hover:bg-zinc-100' }}">
                    Hari Ini
                </a>
                <a href="{{ route('transaksi.index', ['tgl_awal' => date('Y-m-d', strtotime('-6 days')), 'tgl_akhir' => date('Y-m-d')]) }}"
                    class="rounded-full px-3 py-1.5 border bg-zinc-50 text-zinc-600 border-zinc-200 hover:bg-zinc-100 transition">
                    7 Hari Terakhir
                </a>
                <a href="{{ route('transaksi.index', ['tgl_awal' => date('Y-m-01'), 'tgl_akhir' => date('Y-m-t')]) }}"
                    class="rounded-full px-3 py-1.5 border transition {{ $tglAwal === date('Y-m-01') ? 'bg-zinc-950 text-rose-400 border-zinc-950' : 'bg-zinc-50 text-zinc-600 border-zinc-200 hover:bg-zinc-100' }}">
                    Bulan Ini
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('transaksi.index') }}">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label class="block text-xs font-bold text-zinc-500 mb-1.5">Dari Tanggal</label>
                    <input type="date" name="tgl_awal" value="{{ $tglAwal }}"
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2 text-xs font-medium text-zinc-800 focus:border-rose-400 focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-500 mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" value="{{ $tglAkhir }}"
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2 text-xs font-medium text-zinc-800 focus:border-rose-400 focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-500 mb-1.5">Kategori</label>
                    <select name="category_id"
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2 text-xs font-medium text-zinc-800 focus:border-rose-400 focus:bg-white focus:outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat->id }}" {{ (string) $filterKat === (string) $kat->id ? 'selected' : '' }}>
                                {{ ucfirst($kat->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-500 mb-1.5">Jenis Transaksi</label>
                    <select name="type"
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2 text-xs font-medium text-zinc-800 focus:border-rose-400 focus:bg-white focus:outline-none">
                        <option value="">Semua Jenis</option>
                        <option value="income" {{ $filterJenis === 'income' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="expense" {{ $filterJenis === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-500 mb-1.5">Pencarian</label>
                    <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama / catatan..."
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2 text-xs font-medium text-zinc-800 focus:border-rose-400 focus:bg-white focus:outline-none">
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-zinc-100 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-zinc-400">Rentang otomatis disinkronkan ke seluruh ringkasan statistik kas.</p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('transaksi.index') }}"
                        class="rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2 text-xs font-semibold text-zinc-600 hover:bg-zinc-100 transition">
                        Reset Filter
                    </a>
                    <button type="submit"
                        class="rounded-2xl bg-zinc-950 px-4 py-2 text-xs font-bold text-white hover:bg-zinc-800 transition cursor-pointer">
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </section>

    {{-- tabel riwatyat transsaksi --}}
    <section class="overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-200 bg-zinc-50/70 px-6 py-4">
            <p class="text-xs font-medium text-zinc-600">
                Menampilkan <strong class="text-zinc-900">{{ $jumlahEntri }} transaksi</strong> periode
                <strong class="text-zinc-900">{{ \Carbon\Carbon::parse($tglAwal)->format('d M Y') }} –
                    {{ \Carbon\Carbon::parse($tglAkhir)->format('d M Y') }}</strong>
            </p>
            <div class="flex flex-wrap items-center gap-3 text-xs font-semibold">
                <span class="text-emerald-600">Masuk: Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span>
                <span class="text-rose-600">Keluar: Rp {{ number_format($totalKeluar, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-200 bg-zinc-50/40 text-[11px] font-bold uppercase tracking-wider text-zinc-400">
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5">Deskripsi / Catatan</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Jenis</th>
                        <th class="px-6 py-3.5 text-right">Nominal</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 text-sm">
                    @forelse ($daftarTransaksi as $row)
                        <tr class="hover:bg-zinc-50/80 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-zinc-900 text-xs">
                                    {{ \Carbon\Carbon::parse($row->transaction_date)->format('d M Y') }}</div>
                                <div class="text-[11px] text-zinc-400">
                                    {{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-bold text-zinc-900 text-xs">
                                    {{ !empty($row->description) ? $row->description : ucfirst($row->category_name ?? 'Transaksi') }}
                                </div>
                                <div class="text-[11px] text-zinc-400">
                                    {{ ucfirst($row->category_name ?? 'Tanpa Kategori') }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-1 text-[11px] font-semibold text-zinc-700">
                                    • {{ ucfirst($row->category_name ?? '-') }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($row->type === 'income')
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                        ↓ Pemasukan
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700">
                                        ↑ Pengeluaran
                                    </span>
                                @endif
                            </td>

                            <td
                                class="px-6 py-4 whitespace-nowrap text-right text-xs font-extrabold {{ $row->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ ($row->type === 'income' ? '+Rp ' : '-Rp ') . number_format($row->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <form action="{{ route('transaksi.destroy', $row->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Transaksi"
                                        class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-rose-50 p-2 text-rose-600 hover:bg-rose-100 transition cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="h-3.5 w-3.5">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                            <path d="M10 11v6" />
                                            <path d="M14 11v6" />
                                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-xs text-zinc-400">
                                Belum ada data transaksi pada rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL TAMBAH TRANSAKSI (TAILWIND NATIVE MODAL) --}}
    <div id="modalTambahTransaksi"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
        <div class="w-full max-w-md rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-zinc-100 pb-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-rose-500">Entri Baru</p>
                    <h3 class="text-lg font-extrabold text-zinc-900">Catat Transaksi</h3>
                </div>
                <button type="button" onclick="tutupModalTransaksi()"
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-100 text-zinc-500 hover:bg-zinc-200 transition cursor-pointer">
                    ✕
                </button>
            </div>

            <form method="POST" action="{{ route('transaksi.store') }}" class="mt-4 space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-zinc-600 mb-2">Jenis Transaksi</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="type" id="jenisMasuk" value="income" class="peer sr-only" required>
                            <div
                                class="rounded-2xl border border-zinc-200 py-2.5 text-center text-xs font-bold text-zinc-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition">
                                ↓ Pemasukan
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="type" id="jenisKeluar" value="expense" class="peer sr-only" checked required>
                            <div
                                class="rounded-2xl border border-zinc-200 py-2.5 text-center text-xs font-bold text-zinc-600 peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 transition">
                                ↑ Pengeluaran
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-zinc-600 mb-1.5">Nominal (Rp)</label>
                        <input type="text" id="inputNominal" name="amount" required
                            class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs font-semibold text-zinc-900 focus:border-rose-400 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-600 mb-1.5">Tanggal</label>
                        <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                            class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs font-semibold text-zinc-900 focus:border-rose-400 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-600 mb-1.5">Kategori</label>
                    <select id="modalCategorySelect" name="category_id" required
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs font-semibold text-zinc-900 focus:border-rose-400 focus:bg-white focus:outline-none">
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat->id }}" data-type="{{ $kat->type }}">
                                {{ ucfirst($kat->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-600 mb-1.5">Deskripsi / Catatan</label>
                    <input type="text" name="description"
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs font-semibold text-zinc-900 focus:border-rose-400 focus:bg-white focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                    <button type="button" onclick="tutupModalTransaksi()"
                        class="rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs font-semibold text-zinc-600 hover:bg-zinc-100 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-2xl bg-zinc-950 px-5 py-2.5 text-xs font-bold text-rose-400 hover:bg-zinc-800 transition cursor-pointer">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function bukaModalTransaksi() {
            const modal = document.getElementById('modalTambahTransaksi');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalTransaksi() {
            const modal = document.getElementById('modalTambahTransaksi');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    <script src="{{ asset('js/transaksi.js') }}"></script>
@endsection