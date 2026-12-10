<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $defaultBulan = now()->format('Y-m');
        $bulanDipilih = $request->query('bulan', $defaultBulan);

        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulanDipilih)) {
            $bulanDipilih = $defaultBulan;
        }

        [$tahun, $bulanAngka] = explode('-', $bulanDipilih);

        $baseQuery = DB::table('transactions')
            ->leftJoin('categories', 'transactions.category_id', '=', 'categories.id')
            ->when(Auth::check(), function ($query) {
                $query->where('transactions.user_id', Auth::id());
            });

        // Rekap per bulan (01 - 12) di tahun terpilih untuk grafik tangga & pilihan bulan
        $rekapTahunanRaw = (clone $baseQuery)
            ->whereYear('transactions.transaction_date', $tahun)
            ->selectRaw("
                DATE_FORMAT(transactions.transaction_date, '%Y-%m') as ym,
                SUM(CASE WHEN transactions.type = 'income' THEN transactions.amount ELSE 0 END) as total_income,
                SUM(CASE WHEN transactions.type = 'expense' THEN transactions.amount ELSE 0 END) as total_expense
            ")
            ->groupBy('ym')
            ->get()
            ->keyBy('ym');

        $namaBulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        $dataPerBulan = [];
        foreach ($namaBulan as $m => $labelBulan) {
            $ymKey = "{$tahun}-{$m}";
            $row = $rekapTahunanRaw->get($ymKey);
            $income = $row ? (float) $row->total_income : 0.0;
            $expense = $row ? (float) $row->total_expense : 0.0;

            $dataPerBulan[$ymKey] = [
                'label' => "{$labelBulan} {$tahun}",
                'short_label' => $labelBulan,
                'pemasukan' => $income,
                'pengeluaran' => $expense,
                'tersisa' => $income - $expense,
            ];
        }

        $ringkasanBulan = $dataPerBulan[$bulanDipilih] ?? [
            'label' => ($namaBulan[$bulanAngka] ?? $bulanAngka) . " {$tahun}",
            'short_label' => $namaBulan[$bulanAngka] ?? $bulanAngka,
            'pemasukan' => 0.0,
            'pengeluaran' => 0.0,
            'tersisa' => 0.0,
        ];

        // Rincian transaksi pada bulan terpilih
        $transaksiBulanIni = (clone $baseQuery)
            ->whereYear('transactions.transaction_date', $tahun)
            ->whereMonth('transactions.transaction_date', $bulanAngka)
            ->select(
                'transactions.id',
                'transactions.transaction_date',
                'transactions.type',
                'transactions.amount',
                'transactions.description',
                'categories.name as category_name'
            )
            ->orderByDesc('transactions.transaction_date')
            ->orderByDesc('transactions.id')
            ->get();

        return view('page.laporan-page', [
            'bulanDipilih' => $bulanDipilih,
            'tahunAktif' => $tahun,
            'ringkasanBulan' => $ringkasanBulan,
            'dataPerBulan' => $dataPerBulan,
            'transaksiBulanIni' => $transaksiBulanIni,
        ]);
    }
}