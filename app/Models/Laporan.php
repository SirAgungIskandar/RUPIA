<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Laporan extends Model
{
    // Mengarah ke tabel transactions sebagai sumber data utama laporan
    protected $table = 'transactions';

    public $timestamps = false;

    /**
     * Ambil daftar rincian transaksi pada bulan & tahun tertentu (YYYY-MM).
     */
    public static function getTransaksiBulanan(string $bulanDipilih)
    {
        [$tahun, $bulan] = explode('-', $bulanDipilih);

        return DB::table('transactions')
            ->leftJoin('categories', 'transactions.category_id', '=', 'categories.id')
            ->select(
                'transactions.id',
                'transactions.transaction_date',
                'transactions.type',
                'transactions.amount',
                'transactions.description',
                'categories.name as category_name'
            )
            ->whereYear('transactions.transaction_date', $tahun)
            ->whereMonth('transactions.transaction_date', $bulan)
            ->orderByDesc('transactions.transaction_date')
            ->orderByDesc('transactions.id')
            ->get();
    }

    /**
     * Hitung rekap pemasukan, pengeluaran, dan sisa uang per bulan dalam satu tahun.
     */
    public static function getRekapTahunan(int $tahun): array
    {
        $namaBulan = [
            1 => ['label' => 'Januari', 'short' => 'Jan'],
            2 => ['label' => 'Februari', 'short' => 'Feb'],
            3 => ['label' => 'Maret', 'short' => 'Mar'],
            4 => ['label' => 'April', 'short' => 'Apr'],
            5 => ['label' => 'Mei', 'short' => 'Mei'],
            6 => ['label' => 'Juni', 'short' => 'Jun'],
            7 => ['label' => 'Juli', 'short' => 'Jul'],
            8 => ['label' => 'Agustus', 'short' => 'Agu'],
            9 => ['label' => 'September', 'short' => 'Sep'],
            10 => ['label' => 'Oktober', 'short' => 'Okt'],
            11 => ['label' => 'November', 'short' => 'Nov'],
            12 => ['label' => 'Desember', 'short' => 'Des'],
        ];

        $hasil = [];

        for ($m = 1; $m <= 12; $m++) {
            $ym = sprintf('%04d-%02d', $tahun, $m);

            $pemasukan = (float) DB::table('transactions')
                ->whereYear('transaction_date', $tahun)
                ->whereMonth('transaction_date', $m)
                ->where('type', 'income')
                ->sum('amount');

            $pengeluaran = (float) DB::table('transactions')
                ->whereYear('transaction_date', $tahun)
                ->whereMonth('transaction_date', $m)
                ->where('type', 'expense')
                ->sum('amount');

            $hasil[$ym] = [
                'ym'          => $ym,
                'label'       => $namaBulan[$m]['label'] . ' ' . $tahun,
                'short_label' => $namaBulan[$m]['short'],
                'pemasukan'   => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'tersisa'     => $pemasukan - $pengeluaran,
            ];
        }

        return $hasil;
    }
}