<?php
// Halaman Dashboard Owner - Toko Sepatu An-Nur
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'minggu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - Toko Sepatu AN-NUR</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Gold & White Luxury CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=<?php echo time(); ?>">
</head>
<body class="min-vh-100 m-0" data-stok-url="{{ route('owner.stok') }}" data-login-url="{{ route('login') }}">
    <!-- Pembungkus utama dibuat transparan penuh agar background body terlihat -->
    <div class="w-100 min-vh-100 d-flex flex-column bg-transparent">
        
        <!-- HEADER -->
        <header class="app-header d-flex justify-content-between align-items-center px-4 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px);">
            <div class="d-flex align-items-center gap-3">
                <button class="wf-btn-light p-0 d-flex align-items-center justify-content-center shadow-sm" 
                        type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOwner" aria-controls="sidebarOwner"
                        style="width: 42px; height: 42px;">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 44px; height: 44px;">
                        <img src="{{ asset('aset/logo.png') }}" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                    </div>
                    <div class="lh-xs">
                        <span class="text-uppercase fw-semibold text-muted d-block" style="font-size: 10px; letter-spacing: 1px;">Toko Sepatu</span>
                        <strong class="fw-bold text-dark" style="font-size: 20px; letter-spacing: -0.5px;">AN-NUR</strong>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <!-- Tombol Lonceng Notifikasi -->
                <a href="{{ route('owner.dashboard') }}" class="wf-btn-light position-relative p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-sm" style="width: 42px; height: 42px;">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </a>
                <div class="vr mx-1 my-auto" style="height: 24px;"></div>
                                <!-- Profil Owner: klik -> dropdown profil + logout -->
                                <div class="dropdown">
                                    <button type="button" id="profilOwnerBtn" data-bs-toggle="dropdown" aria-expanded="false" class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2" title="Profil">
                                        <span class="text-end lh-sm d-none d-sm-block">
                                            <strong class="d-block fw-bold text-dark" id="ownerNamaHeader" style="font-size: 13px;">Owner Toko</strong>
                                            <small class="text-muted" id="ownerRoleHeader" style="font-size: 11px;">Owner</small>
                                        </span>
                                        <span class="wf-btn-dark p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                                            <i class="bi bi-person-fill fs-5"></i>
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="profilOwnerBtn">
                                        <li class="px-3 py-2">
                                            <strong class="d-block text-dark" id="ownerNamaMenu" style="font-size: 13px;">Owner Toko</strong>
                                            <small class="text-muted d-block" id="ownerEmailMenu" style="font-size: 11px;">-</small>
                                            <small class="text-muted d-block" id="ownerCabMenu" style="font-size: 11px;">-</small>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a href="{{ route('owner.profile') }}" class="dropdown-item"><i class="bi bi-person-circle me-2"></i>Lihat Profil</a></li>
                                        <li><button type="button" class="dropdown-item" id="btnLogoutOwner"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></li>
                                    </ul>
                                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container-fluid" style="max-width: 1400px;">
            <div class="mb-4">
                <h3 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Dashboard Owner</h3>
                <p class="text-muted mb-0 small"><i class="bi bi-calendar3 me-1"></i> Hari ini: <strong><?php echo date('d M Y'); ?></strong></p>
            </div>

            <!-- Ringkasan Omset — Satu Kartu (Hari Ini + Semua Masa) -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <a href="{{ route('owner.total_omset') }}" class="wf-box-solid p-4 d-block text-decoration-none text-dark shadow-sm bg-white rounded-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted fw-bold d-block mb-1" style="font-size: 13px;">Total Omset Hari Ini</small>
                                <h3 class="fw-bold mb-1 text-dark" style="font-size: 26px;" id="dashOmset">-</h3>
                                <hr style="border-top: 1px dashed var(--gold-border); opacity: 0.5; margin: 8px 0 10px;">
                                <small class="text-muted fw-bold d-block mb-1" style="font-size: 13px;">Total Omset Semua Masa</small>
                                <h3 class="fw-bold mb-0 text-dark" style="font-size: 28px;" id="dashOmsetSemua">-</h3>
                                <small class="text-muted" id="dashOmsetJml" style="font-size: 11px;"></small>
                            </div>
                            <!-- Tombol Panah -->
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                                <i class="bi bi-arrow-right text-warning fs-5"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Ringkasan Stok (Issue #25) — angka diisi dari GET /api/stocks -->
            <div class="row g-3 mb-4" id="kartuStokDashboard">
                <div class="col-md-4">
                    <a href="" data-stok-link="all" class="wf-box-solid p-3 d-flex justify-content-between align-items-center text-decoration-none text-dark rounded-4 shadow-sm h-100 bg-white">
                        <div>
                            <small class="text-muted d-block" style="font-size: 13px;">Total Varian Aktif</small>
                            <h4 class="mb-0 fw-bold mt-1" id="dashStokTotal">-</h4>
                        </div>
                        <div class="p-3 rounded-3" style="background-color: var(--gold-soft-bg); color: var(--gold-primary);">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="" data-stok-link="menipis" class="wf-box-solid p-3 d-flex justify-content-between align-items-center text-decoration-none text-dark rounded-4 shadow-sm h-100 bg-white">
                        <div>
                            <small class="text-muted d-block" style="font-size: 13px;">Stok Menipis (&le; batas minimum)</small>
                            <h4 class="mb-0 fw-bold mt-1" style="color: var(--gold-hover);" id="dashStokMenipis">-</h4>
                        </div>
                        <div class="p-3 rounded-3" style="background-color: #FFF8E1; color: var(--gold-hover);">
                            <i class="bi bi-exclamation-triangle fs-4"></i>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="" data-stok-link="habis" class="wf-box-solid p-3 d-flex justify-content-between align-items-center text-decoration-none text-dark rounded-4 shadow-sm h-100 bg-white">
                        <div>
                            <small class="text-muted d-block" style="font-size: 13px;">Stok Habis (0)</small>
                            <h4 class="mb-0 fw-bold mt-1 text-danger" id="dashStokHabis">-</h4>
                        </div>
                        <div class="p-3 rounded-3 bg-danger-subtle text-danger">
                            <i class="bi bi-x-octagon fs-4"></i>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Menu Kelola Owner (4 Kotak Rapi) -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('owner.produk') }}" class="wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center shadow-sm h-100 text-decoration-none text-dark bg-white" style="min-height: 130px;">
                        <i class="bi bi-box-seam fs-1 mb-2" style="color: var(--gold-primary);"></i>
                        <span class="fw-bold" style="font-size: 14px;">Kelola Produk</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('owner.stok') }}" class="wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center shadow-sm h-100 text-decoration-none text-dark bg-white" style="min-height: 130px;">
                        <i class="bi bi-boxes fs-1 mb-2" style="color: var(--gold-primary);"></i>
                        <span class="fw-bold" style="font-size: 14px;">Daftar &amp; Cek Stok</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('owner.akun') }}" class="wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center shadow-sm h-100 text-decoration-none text-dark bg-white" style="min-height: 130px;">
                        <i class="bi bi-people-fill fs-1 mb-2" style="color: var(--gold-primary);"></i>
                        <span class="fw-bold" style="font-size: 14px;">Kelola Akun</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('owner.barcode') }}" class="wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center shadow-sm h-100 text-decoration-none text-dark bg-white" style="min-height: 130px;">
                        <i class="bi bi-upc-scan fs-1 mb-2" style="color: var(--gold-primary);"></i>
                        <span class="fw-bold" style="font-size: 14px;">Kelola Barcode</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('owner.total_omset') }}" class="wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center shadow-sm h-100 text-decoration-none text-dark bg-white" style="min-height: 130px;">
                        <i class="bi bi-wallet2 fs-1 mb-2" style="color: var(--gold-primary);"></i>
                        <span class="fw-bold" style="font-size: 14px;">Kelola Omset</span>
                    </a>
                </div>
            <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('owner.cabang') }}" class="wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center shadow-sm h-100 text-decoration-none text-dark bg-white" style="min-height: 130px;">
                        <i class="bi bi-shop fs-1 mb-2" style="color: var(--gold-primary);"></i>
                        <span class="fw-bold" style="font-size: 14px;">Kelola Cabang</span>
                    </a>
                </div>
            </div>
            <div class="wf-box-solid p-4 mb-3 bg-white shadow-sm">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
                    <div>
                        <span class="wf-chart-title d-block">Grafik Penjualan</span>
                        <small class="wf-chart-sub">Analisis Performa Toko</small>
                        <span class="wf-chart-total mt-2" id="chartTotal"></span>
                    </div>
                    <div class="btn-group wf-box p-1 bg-white border" role="group" style="font-size: 12px; border-color: var(--gold-border) !important; border-radius: 10px;">
                        <a href="?filter=hari" class="btn btn-sm border-0 fw-bold px-3 <?php echo ($filter == 'hari') ? 'wf-btn-dark' : 'text-dark'; ?>">Hari</a>
                        <a href="?filter=minggu" class="btn btn-sm border-0 fw-bold px-3 <?php echo ($filter == 'minggu') ? 'wf-btn-dark' : 'text-dark'; ?>">Minggu</a>
                        <a href="?filter=bulan" class="btn btn-sm border-0 fw-bold px-3 <?php echo ($filter == 'bulan') ? 'wf-btn-dark' : 'text-dark'; ?>">Bulan</a>
                        <a href="?filter=tahun" class="btn btn-sm border-0 fw-bold px-3 <?php echo ($filter == 'tahun') ? 'wf-btn-dark' : 'text-dark'; ?>">Tahun</a>
                    </div>
                </div>

                <div class="chart-box">
                    <div class="chart-yaxis" id="chartYAxis"></div>
                    <div class="chart-plot">
                        <div id="chartGrid" aria-hidden="true"></div>
                        <div class="chart-bars-inner" id="chartContainer"></div>
                        <div class="chart-xlabels" id="chartXLabels"></div>
                    </div>
                </div>
                <div id="chartEmpty" class="text-center text-muted small py-3" style="display:none;">Belum ada transaksi pada periode ini</div>
            </div>
        </main>
    </div>

    <!-- SIDEBAR OWNER -->
    <div class="offcanvas offcanvas-start offcanvas-sidebar bg-white" tabindex="-1" id="sidebarOwner" aria-labelledby="sidebarOwnerLabel">
        <div class="offcanvas-header border-bottom px-4 py-3" style="border-color: var(--gold-border) !important;">
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 40px; height: 40px;">
                    <img src="{{ asset('aset/logo.png') }}" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                </div>
                <h5 class="offcanvas-title fw-bold mb-0 text-dark" id="sidebarOwnerLabel" style="font-size: 18px; letter-spacing: 0.5px;">AN-NUR (OWNER)</h5>
            </div>
            <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-3 py-4 d-flex flex-column justify-content-between">
            <div class="nav flex-column">
                <a href="{{ route('owner.dashboard') }}" class="nav-link-wf active">
                    <i class="bi bi-grid-1x2-fill fs-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('owner.produk') }}" class="nav-link-wf">
                    <i class="bi bi-box-seam fs-5"></i>
                    <span>Kelola Produk</span>
                </a>
                <a href="{{ route('owner.akun') }}" class="nav-link-wf">
                    <i class="bi bi-people-fill fs-5"></i>
                    <span>Kelola Akun</span>
                </a>
                <a href="{{ route('owner.barcode') }}" class="nav-link-wf">
                    <i class="bi bi-upc-scan fs-5"></i>
                    <span>Kelola Barcode</span>
                </a>
                <a href="{{ route('owner.total_omset') }}" class="nav-link-wf">
                    <i class="bi bi-wallet2 fs-5"></i>
                    <span>Total Omset</span>
                </a>
            </div>
            
            <div class="pt-3 border-top" style="border-color: var(--gold-border) !important;">
                <div class="p-2.5 rounded-3 d-flex align-items-center gap-3" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 38px; height: 38px; background: linear-gradient(135deg, #D4AF37 0%, #C59B27 100%);">
                        <i class="bi bi-person-fill fs-6"></i>
                    </div>
                    <div class="lh-sm">
                        <strong class="d-block fw-bold text-dark" id="ownerNamaSidebar" style="font-size: 13px;">Owner Toko</strong>
                        <small class="text-muted" id="ownerCabSidebar" style="font-size: 11px;">Pusat Kediri</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Issue #25 — kartu ringkasan stok di dashboard.
        // Angka diambil dari GET /api/stocks (ringkasan server), bukan hardcoded.
        // URL Blade lewat data-* di <body> supaya linter editor tidak marah
        // (VS Code tidak mengenali sintaks Blade di dalam <script>).
        (function () {
            const STOK_URL = document.body.dataset.stokUrl;
            const LOGIN_URL = document.body.dataset.loginUrl;

            // Kartu bisa diklik: bawa ke halaman stok dengan filter status.
            document.querySelectorAll('[data-stok-link]').forEach(function (el) {
                const s = el.getAttribute('data-stok-link');
                el.href = s === 'all' ? STOK_URL : STOK_URL + '?status=' + s;
            });

            const token = localStorage.getItem('annur_token');
                        if (!token) {
                            window.location.href = LOGIN_URL;
                            return;
                        }

                        // Profil owner dari /api/me (nama, role, branch)
                        fetch('/api/me', {
                            headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                        }).then(function (res) {
                            if (res.status === 401) { return null; }
                            return res.json();
                        }).then(function (hasil) {
                            if (!hasil || !hasil.success || !hasil.data) return;
                            const u = hasil.data.user;
                            document.getElementById('ownerNamaHeader').textContent = u.name || 'Owner Toko';
                            document.getElementById('ownerRoleHeader').textContent = (u.role || 'owner').trim().toLowerCase().replace(' ', '');
                            const elNamaSidebarEl = document.getElementById('ownerNamaSidebar');
                            if (elNamaSidebarEl) elNamaSidebarEl.textContent = u.name || 'Owner Toko';
                const mNama = document.getElementById('ownerNamaMenu');
                const mEmail = document.getElementById('ownerEmailMenu');
                const mCab = document.getElementById('ownerCabMenu');
                if (mNama) mNama.textContent = u.name || 'Owner Toko';
                if (mEmail) mEmail.textContent = u.email || '-';
                if (mCab) mCab.textContent = (u.branch && u.branch.name) ? u.branch.name : 'Semua Cabang';
                            if (u.branch && u.branch.name) {
                                const elCabSidebar = document.getElementById('ownerCabSidebar');
                                if (elCabSidebar) elCabSidebar.textContent = u.branch.name;
                            }
                        }).catch(function () {
                            // API mati / jaringan bermasalah: teks default tetap "Owner Toko"
                        });

            const btnLogoutOwner = document.getElementById('btnLogoutOwner');
            if (btnLogoutOwner) btnLogoutOwner.addEventListener('click', function () {
                fetch('/api/logout', { method: 'POST', headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' } })
                    .catch(function () {})
                    .finally(function () {
                        localStorage.removeItem('annur_token');
                        localStorage.removeItem('annur_user');
                        window.location.href = LOGIN_URL;
                    });
            });

            fetch('/api/stocks?per_page=1', {
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
            }).then(function (res) {
                if (res.status === 401) {
                    localStorage.removeItem('annur_token');
                    localStorage.removeItem('annur_user');
                    window.location.href = LOGIN_URL;
                    return null;
                }
                return res.json();
            }).then(function (hasil) {
                if (!hasil) return;
                const s = hasil.data.summary;
                document.getElementById('dashStokTotal').textContent = s.total_item + ' Varian';
                document.getElementById('dashStokMenipis').textContent = s.low_stock_count + ' Varian';
                document.getElementById('dashStokHabis').textContent = s.out_of_stock_count + ' Varian';
            }).catch(function () {
                // API mati / jaringan bermasalah: kartu tetap menampilkan "-"
            });

            // Total Omset hari ini dari GET /api/omset (sum transactions.total)
            fetch('/api/omset', {
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
            }).then(function (res) {
                if (res.status === 401) { return null; }
                return res.json();
            }).then(function (hasil) {
                if (!hasil || !hasil.data) return;
                const rp = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
                document.getElementById('dashOmset').textContent = rp.format(hasil.data.total_omset);
            }).catch(function () {
                // API mati: kartu tetap "-"
            });

            // Total Omset Semua Masa dari GET /api/omset/sempurna
            fetch('/api/omset/sempurna', {
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
            }).then(function (res) {
                if (res.status === 401) { return null; }
                return res.json();
            }).then(function (hasil) {
                if (!hasil || !hasil.data) return;
                const rp = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
                document.getElementById('dashOmsetSemua').textContent = rp.format(hasil.data.total_omset);
                document.getElementById('dashOmsetJml').textContent = hasil.data.jumlah_transaksi + ' transaksi';
            }).catch(function () {
                // API mati: kartu tetap "-"
            });
            // Grafik penjualan dari GET /api/omset/chart?filter=...
            const CURRENT_FILTER = new URLSearchParams(window.location.search).get('filter') || 'minggu';
            fetch('/api/omset/chart?filter=' + encodeURIComponent(CURRENT_FILTER), {
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
            }).then(function (res) {
                if (res.status === 401) { return null; }
                return res.json();
            }).then(function (hasil) {
                if (!hasil || !hasil.data || !hasil.data.series) return;
                const container = document.getElementById('chartContainer');
                const emptyEl = document.getElementById('chartEmpty');
                if (!container) return;
                const series = hasil.data.series;
                const maxTotal = Math.max.apply(null, series.map(function (b) { return b.total || 0; }).concat([0]));
                // Hari = 24 bar (jam), label sumbu X ditipiskan supaya muat.
                const banyakBar = series.length > 12;
                document.getElementById('chartContainer').classList.toggle('rapat', banyakBar);
                const xlabel = document.getElementById('chartXLabels');
                if (xlabel) xlabel.classList.toggle('rapat', banyakBar);

                if (maxTotal === 0) {
                    container.innerHTML = '';
                    const gEl = document.getElementById('chartGrid');
                    const yEl = document.getElementById('chartYAxis');
                    const xEl0 = document.getElementById('chartXLabels');
                    if (gEl) gEl.innerHTML = '';
                    if (yEl) yEl.innerHTML = '';
                    if (xEl0) xEl0.innerHTML = '';
                    const totEl0 = document.getElementById('chartTotal');
                    if (totEl0) totEl0.textContent = '';
                    if (emptyEl) emptyEl.style.display = '';
                    return;
                }
                if (emptyEl) emptyEl.style.display = 'none';

                // Rupiah ringkas, selalu PERSIS (tidak dibulatkan ke 1 desimal):
                // 12.500 -> "12,5rb", 1.250.000 -> "1,25jt", 500.000 -> "500rb".
                function shortRp(v) {
                    v = Number(v) || 0;
                    function rapikan(n) {
                        // 12,5 -> "12,5"; 1,250 -> "1,25"; 2,0 -> "2"
                        return String(Math.round(n * 100) / 100).replace('.', ',');
                    }
                    if (v >= 1000000) return rapikan(v / 1000000) + 'jt';
                    if (v >= 1000) return rapikan(v / 1000) + 'rb';
                    return String(Math.round(v));
                }

                // Semua label sumbu Y memakai SATU satuan yang sama (rb atau jt)
                // supaya tidak campur "400rb" di bawah dan "1,2jt" di atas.
                function satuanY(nilai) {
                    return Math.max(1, nilai) >= 1000000 ? 'jt' : 'rb';
                }
                function labelY(v, satuan) {
                    const n = satuan === 'jt' ? v / 1000000 : v / 1000;
                    return String(Math.round(n * 100) / 100).replace('.', ',') + satuan;
                }
                function esc(s) { return String(s ?? '').replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
                const rpFull = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 });

                // Skala sumbu Y dibulatkan ke angka "cantik" (1,2,5 x 10^n) supaya
                // label terbaca rapi: 63rb/125rb -> 50rb/100rb/150rb/200rb.
                function niceStep(raw) {
                    const pow = Math.pow(10, Math.floor(Math.log10(raw)));
                    const n = raw / pow;
                    const mults = [1, 1.25, 1.5, 2, 2.5, 3, 4, 5, 6, 8, 10];
                    const mult = mults.find(function (m) { return n <= m; }) || 10;
                    return mult * pow;
                }
                const step = niceStep(Math.max(1, maxTotal / 4));
                const top = step * 4;
                const unitY = satuanY(top);
                const gridEl = document.getElementById('chartGrid');
                const yAxisEl = document.getElementById('chartYAxis');
                if (gridEl && yAxisEl) {
                    let gridHtml = '';
                    let yHtml = '';
                    for (let i = 0; i <= 4; i++) {
                        const val = step * i;
                        const bottomPct = (val / top) * 100; // posisi terhadap tinggi plot bar
                        gridHtml += '<div class="chart-gridline' + (i === 0 ? ' base' : '') + '" style="bottom: ' + bottomPct + '%"></div>';
                        yHtml += '<span style="bottom: ' + bottomPct + '%;">' + esc(i === 0 ? '0' : labelY(val, unitY)) + '</span>';
                    }
                    gridEl.innerHTML = gridHtml;
                    yAxisEl.innerHTML = yHtml;
                }

                // Bar + label nilai di atas tiap bar (mis. Sab: 250rb)
                container.innerHTML = series.map(function (b) {
                    const h = Math.max(4, Math.round((b.total / top) * 100));
                    // Label nilai duduk tepat di ujung atas bar (bottom = tinggi bar).
                    return '<div class="chart-bar-wrapper' + (b.total > 0 ? '' : ' kosong') + '" title="' + esc(b.label) + ': ' + rpFull.format(b.total) + ' (' + (+b.jumlah_transaksi || 0) + ' transaksi)"> '
                        + '<small class="chart-val" style="bottom: ' + h + '%;">' + esc(b.total > 0 ? shortRp(b.total) : (banyakBar ? '' : '0')) + '</small>'
                        + '<div class="chart-bar" style="height: ' + h + '%;"></div>'
                        + '</div>';
                }).join('');

                // Total periode ditulis di bawah judul supaya tidak bingung
                // membandingkan kartu omset (hari ini) dengan grafik (seminggu).
                const totalEl = document.getElementById('chartTotal');
                if (totalEl) {
                    const sumAll = series.reduce(function (a, b) { return a + (Number(b.total) || 0); }, 0);
                    // Total seluruh periode yang dipilih (semua jam / hari / minggu / bulan).
                    const labelPeriode = { hari: 'hari ini', minggu: 'minggu ini', bulan: 'bulan ini', tahun: 'tahun ini' };
                    totalEl.textContent = 'Total ' + (labelPeriode[CURRENT_FILTER] || '') + ': ' + rpFull.format(sumAll);
                }

                const xEl = document.getElementById('chartXLabels');
                if (xEl) {
                    xEl.innerHTML = series.map(function (b, i) {
                        // 24 jam: tampilkan label tiap 2 jam agar tidak bertumpuk.
                        const genap = banyakBar && (i % 2 === 1) ? ' genap' : '';
                        return '<small class="' + (genap ? 'genap' : '') + '">' + esc(b.label) + '</small>';
                    }).join('');
                }
            }).catch(function () {
                // API mati: grafik kosong
            });
        })();
    </script>
</body>
</html>