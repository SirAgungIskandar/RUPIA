@extends('components.layout')

@section('title', 'Laporan Keuangan - RUPIA')
@section('header-title', 'Laporan Keuangan')

@section('content')
    @php
        $totalPemasukan = (float) ($ringkasanBulan['pemasukan'] ?? 0);
        $totalPengeluaran = (float) ($ringkasanBulan['pengeluaran'] ?? 0);
        $uangTersisa = (float) ($ringkasanBulan['tersisa'] ?? 0);
        $bulanEncoded = base64_encode(json_encode(array_values($dataPerBulan)));
    @endphp

    <div class="space-y-5">
        {{-- Ringkasan & Periode --}}
        <section class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-zinc-900">Ringkasan Laporan</h2>
                <p class="text-xs text-zinc-500 mt-0.5">
                    Rekap pemasukan, pengeluaran, dan uang tersisa pada aplikasi RUPIA.
                </p>
            </div>
            <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                <label for="filterBulanLaporan" class="text-xs font-medium text-zinc-600">Bulan:</label>
                <select id="filterBulanLaporan" name="bulan" onchange="this.form.submit()"
                    class="px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 border border-zinc-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-zinc-300">
                    @foreach ($dataPerBulan as $ym => $item)
                        <option value="{{ $ym }}" {{ $bulanDipilih === $ym ? 'selected' : '' }}>
                            {{ $item['label'] }}
                        </option>
                    @endforeach
                </select>
                <span class="px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 border border-zinc-200 text-xs font-medium">
                    Periode: {{ $ringkasanBulan['label'] }}
                </span>
            </form>
        </section>

        {{-- Kartu Statistik --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5">
                <p class="text-xs font-medium text-zinc-500">Total Pemasukan</p>
                <p class="text-xl font-extrabold text-emerald-600 mt-1">
                    Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5">
                <p class="text-xs font-medium text-zinc-500">Total Pengeluaran</p>
                <p class="text-xl font-extrabold text-rose-600 mt-1">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5">
                <p class="text-xs font-medium text-zinc-500">Uang Tersisa</p>
                <p class="text-xl font-extrabold {{ $uangTersisa < 0 ? 'text-rose-600' : 'text-zinc-900' }} mt-1">
                    {{ $uangTersisa < 0 ? '-' : '' }}Rp {{ number_format(abs($uangTersisa), 0, ',', '.') }}
                </p>
            </div>
        </section>

        {{-- Grafik Bulanan: Bulet & Tangga --}}
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5 flex flex-col justify-between">
                <div class="mb-4">
                    <h3 class="text-sm font-bold text-zinc-900">Ringkasan Bulanan (Pemasukan, Pengeluaran & Uang Tersisa)</h3>
                    <p class="text-xs text-zinc-500 mt-0.5">
                        Periode {{ $ringkasanBulan['label'] }}.
                    </p>
                </div>
                <div class="relative h-64 w-full flex items-center justify-center">
                    <canvas id="chartBuletBulanan"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-zinc-200 shadow-sm p-5 flex flex-col justify-between">
                <div class="mb-4">
                    <h3 class="text-sm font-bold text-zinc-900">Grafik Tangga Per Bulan ({{ $tahunAktif }})</h3>
                    <p class="text-xs text-zinc-500 mt-0.5">
                        Pergerakan pemasukan & pengeluaran bertingkat tiap bulan.
                    </p>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="chartTanggaBulanan"></canvas>
                </div>
            </div>
        </section>

        {{-- Tabel Rincian Laporan --}}
        <section class="bg-white rounded-3xl border border-zinc-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-zinc-900">Rincian Transaksi ({{ $ringkasanBulan['label'] }})</h3>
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
                        @if (!empty($transaksiBulanIni) && count($transaksiBulanIni) > 0)
                            @foreach ($transaksiBulanIni as $trx)
                                <tr>
                                    <td class="py-3 px-5 text-xs text-zinc-700">
                                        {{ \Carbon\Carbon::parse($trx->transaction_date)->format('d/m/Y') }}
                                    </td>
                                    <td class="py-3 px-5 text-xs text-zinc-700">
                                        {{ $trx->category_name ?? '-' }}
                                    </td>
                                    <td class="py-3 px-5 text-xs text-zinc-600">
                                        {{ $trx->description ?? '-' }}
                                    </td>
                                    <td class="py-3 px-5 text-xs font-semibold text-right {{ $trx->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $trx->type === 'income' ? '+' : '-' }}Rp {{ number_format((float) $trx->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="py-8 px-5 text-center text-xs text-zinc-400">
                                    Belum ada data laporan untuk bulan ini.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div id="laporanConfig"
        data-bulan-b64="{{ $bulanEncoded }}"
        data-pemasukan="{{ $totalPemasukan }}"
        data-pengeluaran="{{ $totalPengeluaran }}"
        class="hidden"></div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') return;

            const configEl = document.getElementById('laporanConfig');
            if (!configEl) return;

            let dataPerBulan = [];
            try {
                const rawJson = atob(configEl.dataset.bulanB64 || '');
                dataPerBulan = JSON.parse(rawJson || '[]');
            } catch (e) {
                dataPerBulan = [];
            }

            const pemasukanBulan = Number(configEl.dataset.pemasukan || 0);
            const pengeluaranBulan = Number(configEl.dataset.pengeluaran || 0);
            const sisaPositif = Math.max(pemasukanBulan - pengeluaranBulan, 0);

            const formatRupiah = (angka) => 'Rp ' + (Number(angka) || 0).toLocaleString('id-ID');

            const canvasBulet = document.getElementById('chartBuletBulanan');
            if (canvasBulet) {
                const totalBulet = pemasukanBulan + pengeluaranBulan + sisaPositif;
                new Chart(canvasBulet.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Total Pemasukan', 'Total Pengeluaran', 'Uang Tersisa'],
                        datasets: [{
                            data: totalBulet > 0
                                ? [pemasukanBulan, pengeluaranBulan, sisaPositif]
                                : [0, 0, 1],
                            backgroundColor: ['#10b981', '#f43f5e', '#18181b'],
                            borderWidth: 1,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 12, font: { size: 11 } }
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => totalBulet > 0
                                        ? `${ctx.label}: ${formatRupiah(ctx.raw)}`
                                        : 'Belum ada transaksi bulan ini'
                                }
                            }
                        }
                    }
                });
            }

            const canvasTangga = document.getElementById('chartTanggaBulanan');
            if (canvasTangga) {
                new Chart(canvasTangga.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: dataPerBulan.map((d) => d.short_label),
                        datasets: [
                            {
                                label: 'Pemasukan',
                                data: dataPerBulan.map((d) => d.pemasukan),
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.12)',
                                stepped: true,
                                tension: 0,
                                borderWidth: 2,
                            },
                            {
                                label: 'Pengeluaran',
                                data: dataPerBulan.map((d) => d.pengeluaran),
                                borderColor: '#f43f5e',
                                backgroundColor: 'rgba(244, 63, 94, 0.12)',
                                stepped: true,
                                tension: 0,
                                borderWidth: 2,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: { size: 11 },
                                    callback: (val) => formatRupiah(val)
                                }
                            },
                            x: {
                                ticks: { font: { size: 11 } }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 12, font: { size: 11 } }
                            }
                        }
                    }
                });
            }
        })();
    </script>
@endsection