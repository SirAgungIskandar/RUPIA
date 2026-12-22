<?php

namespace App\Http\Controllers;

use App\Models\DashboardRingkasan;
use App\Models\DashboardTabunganImpian;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class dashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = Auth::id() ?? 1;

        $defaultAwal = Carbon::now()->startOfMonth()->toDateString();
        $defaultAkhir = Carbon::now()->endOfMonth()->toDateString();
        $bulanLaluAwal = Carbon::now()->subMonthNoOverflow()->startOfMonth()->toDateString();
        $bulanLaluAkhir = Carbon::now()->subMonthNoOverflow()->endOfMonth()->toDateString();

        $rawAwal = $request->query('tgl_awal');
        $rawAkhir = $request->query('tgl_akhir');
        $filterError = null;

        $tglAwal = $defaultAwal;
        $tglAkhir = $defaultAkhir;

        if ($rawAwal !== null || $rawAkhir !== null) {
            $parsedAwal = $this->parseDateParam($rawAwal);
            $parsedAkhir = $this->parseDateParam($rawAkhir);

            if ($parsedAwal === null || $parsedAkhir === null) {
                $filterError = 'Format tanggal tidak valid. Menampilkan data bulan ini.';
            } elseif ($parsedAwal > $parsedAkhir) {
                $filterError = 'Tanggal mulai tidak boleh melewati tanggal akhir. Menampilkan data bulan ini.';
            } else {
                $tglAwal = $parsedAwal;
                $tglAkhir = $parsedAkhir;
            }
        }

        $dbError = null;
        $ringkasanKeuangan = [
            'pemasukan' => 0.0,
            'pengeluaran' => 0.0,
            'sisa_saldo' => 0.0,
            'jumlah_transaksi' => 0,
        ];

        try {
            $ringkasanKeuangan = DashboardRingkasan::getRingkasanPeriode($userId, $tglAwal, $tglAkhir);
        } catch (QueryException $e) {
            $dbError = 'Data transaksi belum dapat dimuat dari database. Pastikan koneksi database aktif dan tabel transaksi tersedia.';
        }

        $gajiBulanan = (float) $ringkasanKeuangan['pemasukan'];
        $makanMinum = round($gajiBulanan * 0.4);
        $transportasiKuota = round($gajiBulanan * 0.2);
        $tabungan = round($gajiBulanan * 0.2);
        $uangDarurat = round($gajiBulanan * 0.1);
        $totalAlokasi = $makanMinum + $transportasiKuota + $tabungan + $uangDarurat;
        $sisaFleksibel = max(0, $gajiBulanan - $totalAlokasi);
        $targetPemasukan = round($gajiBulanan * 2);

        $persenTerpakai = $gajiBulanan > 0
            ? (int) round(($ringkasanKeuangan['pengeluaran'] / $gajiBulanan) * 100)
            : 0;

        $anggaran = [
            'dasar_pemasukan' => $gajiBulanan,
            'makan_minum' => $makanMinum,
            'transportasi_kuota' => $transportasiKuota,
            'tabungan' => $tabungan,
            'uang_darurat' => $uangDarurat,
            'total_alokasi' => $totalAlokasi,
            'sisa_fleksibel' => $sisaFleksibel,
            'target_pemasukan' => $targetPemasukan,
            'persen_terpakai' => $persenTerpakai,
            'persen_bar' => min(100, max(0, $persenTerpakai)),
            'melebihi_pemasukan' => $ringkasanKeuangan['pengeluaran'] > $gajiBulanan && $ringkasanKeuangan['pengeluaran'] > 0,
        ];

        $presetTanggal = [
            'bulan_ini' => ['awal' => $defaultAwal, 'akhir' => $defaultAkhir, 'aktif' => $tglAwal === $defaultAwal && $tglAkhir === $defaultAkhir],
            'bulan_lalu' => ['awal' => $bulanLaluAwal, 'akhir' => $bulanLaluAkhir, 'aktif' => $tglAwal === $bulanLaluAwal && $tglAkhir === $bulanLaluAkhir],
        ];

        $filterKustomAktif = ! $presetTanggal['bulan_ini']['aktif'] && ! $presetTanggal['bulan_lalu']['aktif'];
        $labelPeriode = $tglAwal === $tglAkhir
            ? Carbon::parse($tglAwal)->translatedFormat('d M Y')
            : Carbon::parse($tglAwal)->translatedFormat('d M Y') . ' s.d. ' . Carbon::parse($tglAkhir)->translatedFormat('d M Y');

        $daftarImpian = DashboardTabunganImpian::all();
        $ringkasanImpian = DashboardTabunganImpian::ringkasan($daftarImpian);

        return view('page.dashboard-page', compact(
            'daftarImpian',
            'ringkasanImpian',
            'ringkasanKeuangan',
            'anggaran',
            'tglAwal',
            'tglAkhir',
            'labelPeriode',
            'presetTanggal',
            'filterKustomAktif',
            'filterError',
            'dbError'
        ));
    }

    private function parseDateParam(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $trimmed = trim($value);

        try {
            $date = Carbon::createFromFormat('Y-m-d', $trimmed);
        } catch (\Throwable) {
            return null;
        }

        if ($date === false || $date->format('Y-m-d') !== $trimmed) {
            return null;
        }

        return $trimmed;
    }

    public function storeTabungan(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:80',
            'target' => 'required|string|max:30',
            'setoran_awal' => 'nullable|string|max:30',
            'tenggat' => 'nullable|date',
        ], [
            'nama.required' => 'Nama impian wajib diisi.',
            'nama.max' => 'Nama impian maksimal 80 karakter.',
            'target.required' => 'Target nominal wajib diisi.',
            'tenggat.date' => 'Format tanggal target tidak valid.',
        ]);

        $target = DashboardTabunganImpian::parseNominal($validated['target']);
        if ($target === null || $target <= 0) {
            return back()
                ->withErrors(['target' => 'Target nominal harus berupa angka lebih dari Rp 0.'])
                ->withInput()
                ->with('tabungan_form', 'tambah');
        }

        $setoranAwal = 0;
        if (filled($validated['setoran_awal'] ?? null)) {
            $parsedAwal = DashboardTabunganImpian::parseNominal($validated['setoran_awal']);
            if ($parsedAwal === null) {
                return back()
                    ->withErrors(['setoran_awal' => 'Setoran awal harus berupa angka yang valid (minimal Rp 0).'])
                    ->withInput()
                    ->with('tabungan_form', 'tambah');
            }
            $setoranAwal = $parsedAwal;
        }

        DashboardTabunganImpian::create(
            $validated['nama'],
            $target,
            $setoranAwal,
            $validated['tenggat'] ?? null
        );

        return redirect()->route('dashboard')
            ->with('status', 'Target tabungan impian berhasil ditambahkan.');
    }

    public function setorTabungan(Request $request, string $id)
    {
        $validated = $request->validate([
            'nominal_setor' => 'required|string|max:30',
        ], [
            'nominal_setor.required' => 'Nominal setoran wajib diisi.',
        ]);

        $nominal = DashboardTabunganImpian::parseNominal($validated['nominal_setor']);
        if ($nominal === null || $nominal <= 0) {
            return back()
                ->withErrors(['nominal_setor' => 'Nominal setoran harus lebih dari Rp 0.'])
                ->withInput()
                ->with('tabungan_form', 'setor')
                ->with('setor_target_id', $id);
        }

        $updated = DashboardTabunganImpian::setor($id, $nominal);
        if ($updated === null) {
            return redirect()->route('dashboard')
                ->with('error', 'Target tabungan impian tidak ditemukan.');
        }

        return redirect()->route('dashboard')
            ->with('status', 'Setoran sebesar Rp ' . number_format($nominal, 0, ',', '.') . ' berhasil ditambahkan ke "' . $updated['nama'] . '".');
    }

    public function destroyTabungan(string $id)
    {
        if (! DashboardTabunganImpian::delete($id)) {
            return redirect()->route('dashboard')
                ->with('error', 'Target tabungan impian tidak ditemukan.');
        }

        return redirect()->route('dashboard')
            ->with('status', 'Target tabungan impian berhasil dihapus.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
