<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

/**
 * Model khusus halaman Dashboard (/dashboard) untuk ringkasan transaksi & perhitungan anggaran.
 * Digunakan oleh App\Http\Controllers\dashboardController.
 */
class DashboardRingkasan
{
    /**
     * Hitung ringkasan pemasukan, pengeluaran, sisa saldo, dan jumlah transaksi pada rentang tanggal.
     *
     * @return array{pemasukan: float, pengeluaran: float, sisa_saldo: float, jumlah_transaksi: int}
     */
    public static function getRingkasanPeriode(int $userId, string $tglAwal, string $tglAkhir): array
    {
        $row = DB::table('transactions')
            ->where('user_id', $userId)
            ->whereBetween('transaction_date', [$tglAwal, $tglAkhir])
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as pemasukan,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as pengeluaran,
                COUNT(*) as jumlah_transaksi
            ")
            ->first();

        $pemasukan = (float) ($row->pemasukan ?? 0);
        $pengeluaran = (float) ($row->pengeluaran ?? 0);

        return [
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'sisa_saldo' => $pemasukan - $pengeluaran,
            'jumlah_transaksi' => (int) ($row->jumlah_transaksi ?? 0),
        ];
    }
}
