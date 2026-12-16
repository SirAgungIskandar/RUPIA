<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulanDipilih = $request->query('bulan', Carbon::now()->format('Y-m'));

        // Validasi format YYYY-MM agar aman jika parameter URL diubah manual
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulanDipilih)) {
            $bulanDipilih = Carbon::now()->format('Y-m');
        }

        $tahunAktif = (int) substr($bulanDipilih, 0, 4);

        // Mengambil data melalui Model Laporan (Penerapan MVC)
        $dataPerBulan = Laporan::getRekapTahunan($tahunAktif);
        $ringkasanBulan = $dataPerBulan[$bulanDipilih];
        $transaksiBulanIni = Laporan::getTransaksiBulanan($bulanDipilih);

        return view('page.laporan-page', compact(
            'bulanDipilih',
            'tahunAktif',
            'dataPerBulan',
            'ringkasanBulan',
            'transaksiBulanIni'
        ));
    }
}