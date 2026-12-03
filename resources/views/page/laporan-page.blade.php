@extends('components.layout')

@section('title', 'Laporan Keuangan - RUPIA')
@section('header-title', 'Laporan Keuangan')

@section('content')
    <div class="space-y-5">
        {{-- Ringkasan & Periode --}}
        <section class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-zinc-900">Ringkasan Laporan</h2>
                <p class="text-xs text-zinc-500 mt-0.5">
                    Rekap pemasukan, pengeluaran, dan saldo bersih pada aplikasi RUPIA.
                </p>
            </div>
            <span class="self-start sm:self-auto px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 border border-zinc-200 text-xs font-medium">
                Periode: {{ now()->translatedFormat('F Y') }}
            </span>
        </section>

        {{-- Kartu Statistik --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5">
                <p class="text-xs font-medium text-zinc-500">Total Pemasukan</p>
                <p class="text-xl font-extrabold text-emerald-600 mt-1">Rp 0</p>
            </div>

            <div class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5">
                <p class="text-xs font-medium text-zinc-500">Total Pengeluaran</p>
                <p class="text-xl font-extrabold text-rose-600 mt-1">Rp 0</p>
            </div>

            <div class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5">
                <p class="text-xs font-medium text-zinc-500">Saldo Bersih</p>
                <p class="text-xl font-extrabold text-zinc-900 mt-1">Rp 0</p>
            </div>
        </section>

        {{-- Tabel Rincian Laporan --}}
        <section class="bg-white rounded-3xl border border-zinc-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-zinc-900">Rincian Transaksi</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-zinc-500 text-xs uppercase border-b border-zinc-200">
                        <tr>
                            <th class="py-3 px-5">Tanggal</th>
                            <th class="py-3 px-5">Kategori</th>
                            <th class="py-3 px-5">Keterangan</th>
                            <th class="py-3 px-5 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <tr>
                            <td colspan="4" class="py-8 px-5 text-center text-xs text-zinc-400">
                                Belum ada data laporan untuk ditampilkan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection