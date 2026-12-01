<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Transaksi - RUPIA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
</head>
<body>

<div class="app-wrapper">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand-box">
            <div class="brand-logo"><i class="bi bi-wallet2"></i></div>
            <div>
                <h1 class="brand-title">RUPIA</h1>
                <span class="brand-subtitle">Keuangan Cerdas & Terkelola</span>
            </div>
        </div>

        <ul class="nav-menu">
            <li><a href="{{ url('/dashboard') }}"><i class="bi bi-grid"></i> Dashboard</a></li>
            <li><a href="{{ route('transaksi.index') }}" class="active"><i class="bi bi-receipt"></i> Transaksi</a></li>
            <li><a href="#"><i class="bi bi-bar-chart-line"></i> Laporan & Grafik</a></li>
            <li><a href="#"><i class="bi bi-tags"></i> Kategori</a></li>
            <li><a href="#"><i class="bi bi-shield-lock"></i> Profil & Keamanan</a></li>
            <li><a href="#"><i class="bi bi-people"></i> Tentang Tim</a></li>
        </ul>

        <div class="sidebar-footer">
            <strong><i class="bi bi-shield-check me-1"></i> Data Terenkripsi</strong>
            Pencatatan kas personal terproteksi dengan standar keamanan finansial.
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <div class="date-pill">
                    <i class="bi bi-calendar3 me-1 text-success"></i> Hari ini, {{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}
                </div>
                <form method="GET" action="{{ route('transaksi.index') }}" class="search-top d-none d-md-block">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="cari" class="form-control border-start-0" placeholder="Cari transaksi, pos biaya, atau catatan..." value="{{ $cari }}">
                    </div>
                </form>
            </div>

            <div class="user-info-box">
                <button class="btn btn-light btn-sm border position-relative"><i class="bi bi-bell"></i></button>
                <div class="user-text">
                    <div class="name">User</div>
                    <div class="role">Pengguna Aktif</div>
                </div>
                <a href="#" class="btn btn-light btn-sm border text-muted" title="Keluar"><i class="bi bi-box-arrow-right"></i></a>
            </div>
        </header>

        <main class="workspace">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- HEADER JUDUL -->
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <div class="module-badge"><i class="bi bi-check-circle-fill me-1"></i> Modul Transaksi Terpadu</div>
                    <h2 class="page-title">Manajemen Arus Kas & Riwayat Transaksi</h2>
                    <p class="page-subtitle">Pantau aliran modal masuk dan keluar secara granular dengan presisi tinggi.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('transaksi.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="btn btn-outline-custom">
                        <i class="bi bi-download me-1"></i> Export Excel/CSV
                    </a>
                    <button type="button" class="btn btn-green" data-bs-toggle="modal" data-bs-target="#modalTambahTransaksi">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Transaksi Baru
                    </button>
                </div>
            </div>

            <!-- 4 KARTU RINGKASAN -->
            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-header">
                            <span>Pemasukan Terfilter</span>
                            <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-graph-up-arrow"></i></div>
                        </div>
                        <div class="stat-value text-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
                        <div class="stat-sub text-success"><i class="bi bi-arrow-up-short"></i> Total arus kas masuk periode ini</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-header">
                            <span>Pengeluaran Terfilter</span>
                            <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-graph-down-arrow"></i></div>
                        </div>
                        <div class="stat-value text-danger">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
                        <div class="stat-sub text-danger"><i class="bi bi-arrow-down-short"></i> Total belanja & beban periode ini</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-header">
                            <span>Surplus Bersih</span>
                            <div class="stat-icon bg-dark text-white"><i class="bi bi-wallet"></i></div>
                        </div>
                        <div class="stat-value text-dark">{{ ($surplusBersih >= 0 ? '+Rp ' : '-Rp ') . number_format(abs($surplusBersih), 0, ',', '.') }}</div>
                        <div class="stat-sub"><i class="bi bi-piggy-bank me-1"></i> Rasio tabungan {{ $rasioTabungan }}%</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-header">
                            <span>Frekuensi Entri</span>
                            <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-journal-text"></i></div>
                        </div>
                        <div class="stat-value text-dark">{{ $jumlahEntri }} <span class="fs-6 fw-normal text-muted">Entri</span></div>
                        <div class="stat-sub">Rata-rata keluar Rp {{ number_format($rataHarian, 0, ',', '.') }}/hari</div>
                    </div>
                </div>
            </div>

            <!-- FILTER RENTANG TANGGAL -->
            <div class="filter-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="fw-bold small">
                        <i class="bi bi-calendar-range me-1 text-success"></i> Filter Rentang Tanggal Interaktif
                        <span class="badge-new">FITUR BARU</span>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('transaksi.index', ['tgl_awal' => date('Y-m-d'), 'tgl_akhir' => date('Y-m-d')]) }}" class="quick-filter-btn {{ ($tglAwal === date('Y-m-d') && $tglAkhir === date('Y-m-d')) ? 'active' : '' }}">Hari Ini</a>
                        <a href="{{ route('transaksi.index', ['tgl_awal' => date('Y-m-d', strtotime('-6 days')), 'tgl_akhir' => date('Y-m-d')]) }}" class="quick-filter-btn">7 Hari Terakhir</a>
                        <a href="{{ route('transaksi.index', ['tgl_awal' => date('Y-m-01'), 'tgl_akhir' => date('Y-m-t')]) }}" class="quick-filter-btn {{ ($tglAwal === date('Y-m-01')) ? 'active' : '' }}">Bulan Ini</a>
                    </div>
                </div>

                <form method="GET" action="{{ route('transaksi.index') }}">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label-sm">Dari Tanggal</label>
                            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="{{ $tglAwal }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-sm">Sampai Tanggal</label>
                            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="{{ $tglAkhir }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-sm">Kategori</label>
                            <select name="category_id" class="form-select form-select-sm">
                                <option value="">Semua Kategori</option>
                                @foreach ($daftarKategori as $kat)
                                    <option value="{{ $kat->id }}" {{ (string)$filterKat === (string)$kat->id ? 'selected' : '' }}>
                                        {{ ucfirst($kat->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-sm">Jenis Transaksi</label>
                            <select name="type" class="form-select form-select-sm">
                                <option value="">Semua Jenis</option>
                                <option value="income" {{ $filterJenis === 'income' ? 'selected' : '' }}>Pemasukan</option>
                                <option value="expense" {{ $filterJenis === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-sm">Pencarian</label>
                            <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama / catatan..." value="{{ $cari }}">
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 pt-3 border-top">
                        <span class="text-muted" style="font-size: 0.74rem;">
                            <i class="bi bi-sliders me-1"></i> Rentang otomatis disinkronkan ke seluruh ringkasan statistik kas.
                        </span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('transaksi.index') }}" class="btn btn-light btn-sm border px-3"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter</a>
                            <button type="submit" class="btn btn-dark btn-sm px-3"><i class="bi bi-funnel me-1"></i> Terapkan Filter</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- TABEL RIWAYAT TRANSAKSI -->
            <div class="table-card">
                <div class="table-summary-bar">
                    <div class="fw-semibold">
                        <span class="badge bg-success rounded-circle me-1"><i class="bi bi-filter"></i></span>
                        Menampilkan <strong>{{ $jumlahEntri }} transaksi</strong> periode <strong>{{ \Carbon\Carbon::parse($tglAwal)->format('d M Y') }} - {{ \Carbon\Carbon::parse($tglAkhir)->format('d M Y') }}</strong>
                    </div>
                    <div class="d-flex gap-3 small fw-semibold">
                        <span class="text-success"><i class="bi bi-check2"></i> Masuk: Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span>
                        <span class="text-danger"><i class="bi bi-arrow-up-right"></i> Keluar: Rp {{ number_format($totalKeluar, 0, ',', '.') }}</span>
                        <span class="bg-light px-2 py-1 rounded border">Net: <strong class="{{ $surplusBersih >= 0 ? 'text-success' : 'text-danger' }}">{{ ($surplusBersih >= 0 ? '+Rp ' : '-Rp ') . number_format(abs($surplusBersih), 0, ',', '.') }}</strong></span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table custom-table mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Deskripsi / Catatan</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th class="text-end">Nominal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarTransaksi as $row)
                                <tr>
                                    <td class="text-nowrap">
                                        <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($row->transaction_date)->format('d M Y') }}</div>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="cat-icon-box">
                                                <i class="bi {{ $row->type === 'income' ? 'bi-cash-stack text-success' : 'bi-bag-dash text-secondary' }}"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ !empty($row->description) ? $row->description : ucfirst($row->category_name ?? 'Transaksi') }}</div>
                                                <small class="text-muted" style="font-size: 0.75rem;">{{ ucfirst($row->category_name ?? 'Tanpa Kategori') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge-kategori">• {{ ucfirst($row->category_name ?? '-') }}</span></td>
                                    <td>
                                        @if ($row->type === 'income')
                                            <span class="badge-masuk"><i class="bi bi-arrow-down-left me-1"></i> Pemasukan</span>
                                        @else
                                            <span class="badge-keluar"><i class="bi bi-arrow-up-right me-1"></i> Pengeluaran</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold {{ $row->type === 'income' ? 'text-success' : 'text-danger' }}">
                                        {{ ($row->type === 'income' ? '+Rp ' : '-Rp ') . number_format($row->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('transaksi.destroy', $row->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger border btn-hapus-transaksi" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Belum ada data transaksi pada rentang tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- MODAL TAMBAH TRANSAKSI -->
<div class="modal fade" id="modalTambahTransaksi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill text-success me-2"></i>Catat Transaksi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('transaksi.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jenis Transaksi</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="type" id="jenisMasuk" value="income" required>
                            <label class="btn btn-outline-success" for="jenisMasuk"><i class="bi bi-arrow-down-left me-1"></i> Pemasukan</label>

                            <input type="radio" class="btn-check" name="type" id="jenisKeluar" value="expense" checked required>
                            <label class="btn btn-outline-danger" for="jenisKeluar"><i class="bi bi-arrow-up-right me-1"></i> Pengeluaran</label>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nominal (Rp)</label>
                            <input type="text" id="inputNominal" name="amount" class="form-control" placeholder="Contoh: 150.000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Tanggal</label>
                            <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select id="modalCategorySelect" name="category_id" class="form-select" required>
                            @foreach ($daftarKategori as $kat)
                                <option value="{{ $kat->id }}" data-type="{{ $kat->type }}">
                                    {{ ucfirst($kat->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold">Deskripsi / Catatan</label>
                        <input type="text" name="description" class="form-control" placeholder="Contoh: Makan siang / Gaji bulanan...">
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-green px-4">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/transaksi.js') }}"></script>
</body>
</html>