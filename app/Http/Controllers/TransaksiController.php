<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id() ?? 1;

        $user = DB::table('users')->where('id', $userId)->first();
        $namaUser = $user->nama_lengkap ?? 'User';

        $daftarKategori = DB::table('categories')
            ->where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        $tglAwal     = $request->input('tgl_awal', date('Y-m-01'));
        $tglAkhir    = $request->input('tgl_akhir', date('Y-m-t'));
        $filterKat   = $request->input('category_id', '');
        $filterJenis = $request->input('type', '');
        $cari        = trim($request->input('cari', ''));

        $query = DB::table('transactions as t')
            ->leftJoin('categories as c', 't.category_id', '=', 'c.id')
            ->select('t.*', 'c.name as category_name')
            ->where('t.user_id', $userId)
            ->whereBetween('t.transaction_date', [$tglAwal, $tglAkhir]);

        if (!empty($filterKat)) {
            $query->where('t.category_id', $filterKat);
        }
        if (!empty($filterJenis)) {
            $query->where('t.type', $filterJenis);
        }
        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('t.description', 'like', "%{$cari}%")
                  ->orWhere('c.name', 'like', "%{$cari}%");
            });
        }

        $daftarTransaksi = $query->orderBy('t.transaction_date', 'desc')
                                 ->orderBy('t.id', 'desc')
                                 ->get();

        if ($request->input('export') === 'csv') {
            $filename = 'Laporan_Transaksi_RUPIA_' . date('Ymd') . '.csv';
            $headers = [
                'Content-Type'        => 'text/csv; charset=utf-8',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];

            $callback = function () use ($daftarTransaksi) {
                $output = fopen('php://output', 'w');
                fputcsv($output, ['Tanggal', 'Kategori', 'Deskripsi', 'Jenis', 'Nominal']);
                foreach ($daftarTransaksi as $row) {
                    fputcsv($output, [
                        $row->transaction_date,
                        $row->category_name ?? 'Tanpa Kategori',
                        $row->description,
                        $row->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                        $row->amount,
                    ]);
                }
                fclose($output);
            };

            return response()->stream($callback, 200, $headers);
        }

        $totalMasuk    = $daftarTransaksi->where('type', 'income')->sum('amount');
        $totalKeluar   = $daftarTransaksi->where('type', 'expense')->sum('amount');
        $jumlahEntri   = $daftarTransaksi->count();
        $surplusBersih = $totalMasuk - $totalKeluar;
        $rasioTabungan = $totalMasuk > 0 ? round(($surplusBersih / $totalMasuk) * 100, 1) : 0;

        $selisihHari   = max(1, (strtotime($tglAkhir) - strtotime($tglAwal)) / 86400 + 1);
        $rataHarian    = $totalKeluar / $selisihHari;

        return view('page.transaksi', compact(
            'namaUser', 'daftarKategori', 'daftarTransaksi',
            'tglAwal', 'tglAkhir', 'filterKat', 'filterJenis', 'cari',
            'totalMasuk', 'totalKeluar', 'jumlahEntri',
            'surplusBersih', 'rasioTabungan', 'rataHarian'
        ));
    }

    public function store(Request $request)
    {
        $userId = Auth::id() ?? 1;

        $request->validate([
            'type'             => 'required|in:income,expense',
            'amount'           => 'required',
            'category_id'      => 'required|integer',
            'transaction_date' => 'required|date',
            'description'      => 'nullable|string',
        ]);

        $amount = (float) str_replace('.', '', $request->amount);

        if ($amount > 0) {
            DB::table('transactions')->insert([
                'user_id'          => $userId,
                'category_id'      => $request->category_id,
                'amount'           => $amount,
                'type'             => $request->type,
                'description'      => $request->description ?? '',
                'transaction_date' => $request->transaction_date,
                'created_at'       => now(),
            ]);
        }

        return redirect()->route('transaksi.index')->with('status', 'Transaksi baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $userId = Auth::id() ?? 1;

        DB::table('transactions')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->delete();

        return redirect()->route('transaksi.index')->with('status', 'Transaksi berhasil dihapus!');
    }
}