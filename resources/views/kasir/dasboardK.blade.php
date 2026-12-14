<?php
// Halaman Dashboard - Toko Sepatu An-Nur
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Sepatu AN-NUR</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Gold & White Luxury CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>
<body class="min-vh-100 m-0">
    <!-- Pembungkus utama diubah agar transparan penuh dan melebar maksimal -->
    <div class="w-100 min-vh-100 d-flex flex-column bg-transparent">
        
        <!-- HEADER -->
        <header class="app-header d-flex justify-content-between align-items-center px-3 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px);">
            <div class="d-flex align-items-center gap-3">
                <button class="wf-btn-light p-0 d-flex align-items-center justify-content-center shadow-sm" 
                        type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu"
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
                <button class="wf-btn-light position-relative p-0 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="bi bi-bell fs-5"></i>
                    <span id="badgeStokMenipis" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" style="font-size: 9px;">0</span>
                </button>
                <div class="vr mx-1 my-auto" style="height: 24px;"></div>
                                <!-- Profil Kasir: klik -> dropdown profil + logout -->
                                <div class="dropdown">
                                    <button type="button" id="profilKasirBtn" data-bs-toggle="dropdown" aria-expanded="false" class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2" title="Profil">
                                        <span class="text-end lh-sm d-none d-sm-block">
                                            <strong class="d-block fw-bold text-dark" id="kasirNamaHeader" style="font-size: 13px;">Petugas Kasir</strong>
                                            <small class="text-muted" id="kasirCabangHeader" style="font-size: 11px;">Kediri (Pusat)</small>
                                        </span>
                                        <span class="wf-btn-dark p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                                            <i class="bi bi-person-fill fs-5"></i>
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="profilKasirBtn">
                                        <li class="px-3 py-2">
                                            <strong class="d-block text-dark" id="kasirNamaMenu" style="font-size: 13px;">Petugas Kasir</strong>
                                            <small class="text-muted d-block" id="kasirEmailMenu" style="font-size: 11px;">-</small>
                                            <small class="text-muted d-block" id="kasirCabMenu" style="font-size: 11px;">Kediri (Pusat)</small>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a href="{{ route('kasir.profile') }}" class="dropdown-item"><i class="bi bi-person-circle me-2"></i>Lihat Profil</a></li>
                                        <li><button type="button" class="dropdown-item" id="btnLogoutKasir"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></li>
                                    </ul>
                                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container-fluid" style="max-width: 1400px;">
            <!-- Header Judul Kasir -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Kasir Overview</h2>
                    <p class="text-muted mb-0 small"><i class="bi bi-calendar3 me-1"></i> Hari ini: <strong><?php echo date('d M Y'); ?></strong></p>
                </div>
                <span class="badge px-3 py-2 rounded-pill border shadow-sm" style="background-color: var(--gold-soft-bg); border-color: var(--gold-border) !important; color: var(--gold-hover);">
                    <i class="bi bi-circle-fill fs-6 text-success me-1" style="font-size: 8px !important;"></i> Sesi Kasir Aktif
                </span>
            </div>

            <!-- Grid Ringkasan (2 Kolom Utama) -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <div class="wf-box-solid p-4 h-100 d-flex flex-column justify-content-between bg-white shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-muted fw-semibold" style="font-size: 13px;">Penjualan Saya Hari Ini</span>
                            <div class="p-2 rounded-circle" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                                <i class="bi bi-wallet2 text-warning fs-5"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1" style="font-size: 28px; color: var(--text-dark);" id="kpiOmset">Rp 0</h3>
                            <span class="text-success small fw-semibold" id="kpiOmsetTrend"><i class="bi bi-arrow-up-right"></i> &ndash;</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="wf-box-solid p-4 h-100 d-flex flex-column justify-content-between bg-white shadow-sm cursor-pointer" id="cardTotalTransaksi" title="Klik untuk lihat daftar transaksi">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-muted fw-semibold" style="font-size: 13px;">Total Transaksi</span>
                            <div class="p-2 rounded-circle" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                                <i class="bi bi-receipt text-warning fs-5"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-baseline gap-3">
                            <h3 class="fw-bold mb-0" style="font-size: 28px; color: var(--text-dark);" id="kpiJumlahTransaksi">0</h3>
                            <span class="badge rounded-pill px-3 py-1 text-dark" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border); font-size: 12px;" id="kpiTransaksiBaru">+0 Baru</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Tombol Aksi Utama (4 Kolom) -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <a href="#" id="btnLaporanPenjualan" class="action-card wf-btn-dark p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center text-decoration-none h-100 shadow-sm" style="min-height: 130px;">
                        <i class="bi bi-pie-chart-fill fs-1 mb-2 text-white"></i>
                        <span class="fw-bold text-white" style="font-size: 14px;">Laporan Penjualan</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('kasir.barcode') }}" class="action-card wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center text-decoration-none text-dark h-100 bg-white shadow-sm" style="min-height: 130px;">
                        <i class="bi bi-qr-code-scan fs-1 mb-2" style="color: var(--gold-primary);"></i>
                        <span class="fw-bold" style="font-size: 14px;">Pindai Barcode</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('kasir.produk') }}" class="action-card wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center text-decoration-none text-dark h-100 bg-white shadow-sm" style="min-height: 130px;">
                        <i class="bi bi-box-seam fs-1 mb-2" style="color: var(--gold-primary);"></i>
                        <span class="fw-bold" style="font-size: 14px;">Cek Stok Barang</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('kasir.tutup_kasir') }}" class="action-card wf-btn-danger-custom p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center text-decoration-none h-100 shadow-sm" style="min-height: 130px;">
                        <i class="bi bi-shield-lock-fill fs-1 mb-2 text-white"></i>
                        <span class="fw-bold text-white" style="font-size: 14px;">Tutup Kasir Harian</span>
                    </a>
                </div>
            </div>

            <!-- Grafik Penjualan (7 Hari Terakhir) -->
            <div class="wf-box-solid p-4 mb-3 bg-white shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="wf-chart-title d-block">Grafik Penjualan</span>
                        <small class="wf-chart-sub">7 Hari Terakhir</small>
                        <span class="wf-chart-total mt-2" id="chartTotalKasir"></span>
                    </div>
                    <span class="badge rounded-pill bg-light text-dark border" style="font-size: 12px; border-color: var(--gold-border) !important;">Minggu Ini</span>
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

    <!-- OFFCANVAS SIDEBAR -->
    <div class="offcanvas offcanvas-start offcanvas-sidebar" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
        <div class="offcanvas-header border-bottom px-4 py-3" style="border-color: var(--gold-border) !important;">
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 40px; height: 40px;">
                    <img src="{{ asset('aset/logo.png') }}" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                </div>
                <h5 class="offcanvas-title fw-bold mb-0 text-dark" id="sidebarMenuLabel" style="font-size: 18px; letter-spacing: 0.5px;">AN-NUR KASIR</h5>
            </div>
            <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-3 py-4 d-flex flex-column justify-content-between">
            <div>
                <div class="nav flex-column">
                    <a href="{{ route('kasir.dashboard') }}" class="nav-link-wf active">
                        <i class="bi bi-grid-1x2-fill fs-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('kasir.barcode') }}" class="nav-link-wf">
                        <i class="bi bi-qr-code-scan fs-5"></i>
                        <span>Pindai Barcode</span>
                    </a>
                    <a href="{{ route('kasir.pembayaran') }}" class="nav-link-wf">
                        <i class="bi bi-calculator fs-5"></i>
                        <span>Pembayaran</span>
                    </a>
                    <a href="{{ route('kasir.produk') }}" class="nav-link-wf">
                        <i class="bi bi-box-seam fs-5"></i>
                        <span>Produk</span>
                    </a>
                    <a href="{{ route('kasir.tutup_kasir') }}" class="nav-link-wf">
                        <i class="bi bi-shield-lock-fill fs-5"></i>
                        <span>Tutup Kasir</span>
                    </a>
                </div>
            </div>
            
            <div class="pt-3 border-top" style="border-color: var(--gold-border) !important;">
                <div class="p-2.5 rounded-3 d-flex align-items-center gap-3" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 38px; height: 38px; background: linear-gradient(135deg, #D4AF37 0%, #C59B27 100%);">
                        <i class="bi bi-person-fill fs-6"></i>
                    </div>
                    <div class="lh-sm">
                        <strong class="d-block fw-bold text-dark" id="kasirNama" style="font-size: 13px;">Petugas Kasir</strong>
                        <small class="text-muted" id="kasirCabang" style="font-size: 11px;">Kediri (Pusat)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal daftar transaksi hari ini -->
    <div class="modal fade" id="modalTransaksi" tabindex="-1" aria-labelledby="modalTransaksiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTransaksiLabel">Daftar Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead><tr><th>Tanggal</th><th>Kasir</th><th>Item</th><th class="text-end">Total</th></tr></thead>
                            <tbody id="modalTransaksiBody"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Ambil data nyata dari API (token kasir dari localStorage setelah login /api/login)
    (async function () {
        var TOKEN = localStorage.getItem('annur_token') || '';
        if (!TOKEN) return; // belum login -> biarkan teks default
        var headers = { 'Authorization': 'Bearer ' + TOKEN, 'Accept': 'application/json' };

        try {
            var me = await (await fetch('/api/me', { headers: headers })).json();
            if (me.success) {
                var u = me.data.user;
                                var hName = document.getElementById('kasirNamaHeader');
                                var hCab  = document.getElementById('kasirCabangHeader');
                                if (hName) hName.textContent = u.name || 'Petugas Kasir';
                                if (hCab && u.branch && u.branch.name) hCab.textContent = u.branch.name;
                var mNamaK = document.getElementById('kasirNamaMenu');
                var mEmailK = document.getElementById('kasirEmailMenu');
                var mCabK = document.getElementById('kasirCabMenu');
                if (mNamaK) mNamaK.textContent = u.name || 'Petugas Kasir';
                if (mEmailK) mEmailK.textContent = u.email || '-';
                if (mCabK && u.branch && u.branch.name) mCabK.textContent = u.branch.name;
                                document.getElementById('kasirNama').textContent = u.name || 'Petugas Kasir';
                if (u.branch && u.branch.name) {
                    document.getElementById('kasirCabang').textContent = u.branch.name;
                }
            }
        } catch (e) { /* offline / token expired: diabaikan */ }

        try {
            var st = await (await fetch('/api/stocks?per_page=1', { headers: headers })).json();
            if (st.success) {
                var low = st.data.summary.low_stock_count;
                if (low > 0) {
                    var badge = document.getElementById('badgeStokMenipis');
                    badge.textContent = low;
                    badge.classList.remove('d-none');
                }
            }
        } catch (e) { /* diabaikan */ }
    })();

    // KPI Hari Ini: ambil omset harian kasir dari /api/omset (+ trend vs kemarin)
    function hariIniLocal(offsetHari) {
        var d = new Date();
        d.setDate(d.getDate() + (offsetHari || 0));
        var m = ('0' + (d.getMonth() + 1)).slice(-2);
        var h = ('0' + d.getDate()).slice(-2);
        return d.getFullYear() + '-' + m + '-' + h;
    }
    function escGlobal(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
    (async function () {
        var TOKEN = localStorage.getItem('annur_token') || '';
        if (!TOKEN) return;
        var headers = { 'Authorization': 'Bearer ' + TOKEN, 'Accept': 'application/json' };
        try {
            var today = hariIniLocal(0);
            var yesterday = hariIniLocal(-1);
            var resToday = await fetch('/api/omset?date=' + today, { headers: headers });
            var resYest = await fetch('/api/omset?date=' + yesterday, { headers: headers });
            var dataToday = resToday.ok ? await resToday.json() : null;
            var dataYest = resYest.ok ? await resYest.json() : null;
            if (dataToday && dataToday.success) {
                var d = dataToday.data;
                var fmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
                document.getElementById('kpiOmset').textContent = fmt.format(d.total_omset || 0);
                document.getElementById('kpiJumlahTransaksi').textContent = d.jumlah_transaksi || 0;
                var baruEl = document.getElementById('kpiTransaksiBaru');
                if (baruEl) baruEl.textContent = '+' + (d.jumlah_transaksi || 0) + ' Baru';
                // Trend vs kemarin
                var trendEl = document.getElementById('kpiOmsetTrend');
                if (trendEl && dataYest && dataYest.success) {
                    var yTotal = dataYest.data.total_omset || 0;
                    if (yTotal > 0) {
                        var pct = Math.round(((d.total_omset - yTotal) / yTotal) * 100);
                        if (pct >= 0) {
                            trendEl.innerHTML = '<i class="bi bi-arrow-up-right"></i> +' + pct + '% dari kemarin';
                        } else {
                            trendEl.className = 'text-danger small fw-semibold';
                            trendEl.innerHTML = '<i class="bi bi-arrow-down-right"></i> ' + pct + '% dari kemarin';
                        }
                    } else {
                        trendEl.textContent = 'Belum ada data kemarin';
                    }
                }
                // branch_id untuk modal: dari /api/me (per_cabang kosong untuk kasir)
                var meRes = await fetch('/api/me', { headers: headers });
                if (meRes.ok) {
                    var me = await meRes.json();
                    if (me.success && me.data.user) {
                        window.kasirBranchId = me.data.user.branch_id || (me.data.user.branch ? me.data.user.branch.id : null);
                    }
                }
            }
        } catch (e) { /* diabaikan */ }
    })();

    // Modal daftar transaksi hari ini (Laporan Penjualan = transaksi kasir ini saja, tanpa detail pembayaran)
    function openTransaksiModal() {
        var TOKEN = localStorage.getItem('annur_token') || '';
        if (!TOKEN) return;
        var branchId = window.kasirBranchId;
        function muat(bid) {
            var today = hariIniLocal(0);
            var url = '/api/omset/branch/' + bid + '?date=' + today;
            fetch(url, { headers: { 'Authorization': 'Bearer ' + TOKEN, 'Accept': 'application/json' } })
                .then(function (res) { return res.json(); })
                .then(function (hasil) {
                    if (!hasil.success) { alert('Gagal ambil transaksi'); return; }
                    var transaksi = hasil.data.transaksi || [];
                    var html = transaksi.length ? transaksi.map(function (t) {
                        var rp = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
                        var itemStr = (t.items || []).map(function (it) { return escGlobal((it.jumlah || 0) + 'x ' + (it.nama || it.sku || 'Produk')); }).join(', ');
                        return '<tr><td>' + escGlobal(t.tanggal || '-') + '</td><td>' + escGlobal(t.kasir || '-') + '</td><td>' + (itemStr || '-') + '</td><td class="text-end fw-bold">' + rp.format(t.total || 0) + '</td></tr>';
                    }).join('') : '<tr><td colspan="4" class="text-center text-muted">Belum ada transaksi hari ini</td></tr>';
                    document.getElementById('modalTransaksiBody').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalTransaksi'));
                    modal.show();
                });
        }
        if (branchId) { muat(branchId); return; }
        // Belum ketahuan branch_id: tanya /api/me dulu
        fetch('/api/me', { headers: { 'Authorization': 'Bearer ' + TOKEN, 'Accept': 'application/json' } })
            .then(function (res) { return res.json(); })
            .then(function (me) {
                if (!me.success || !me.data.user) { alert('Sesi tidak ditemukan, login ulang.'); return; }
                var bid = me.data.user.branch_id || (me.data.user.branch ? me.data.user.branch.id : null);
                if (!bid) { alert('Branch tidak ditemukan'); return; }
                window.kasirBranchId = bid;
                muat(bid);
            });
    }

    // Click handler Total Transaksi card + tombol Laporan Penjualan
    document.addEventListener('DOMContentLoaded', function () {
        var card = document.getElementById('cardTotalTransaksi');
        if (card) card.addEventListener('click', openTransaksiModal);
        var btnLap = document.getElementById('btnLaporanPenjualan');
        if (btnLap) btnLap.addEventListener('click', function (e) { e.preventDefault(); openTransaksiModal(); });
    });

    // Grafik penjualan Kasir: minggu ini dari GET /api/omset/chart?filter=minggu
    // (server hanya mengirim transaksi milik kasir yang login).
    (function () {
        var TOKEN = localStorage.getItem('annur_token') || '';
        if (!TOKEN) return;

        function shortRp(v) {
            v = Number(v) || 0;
            function rapikan(n) { return String(Math.round(n * 100) / 100).replace('.', ','); }
            if (v >= 1000000) return rapikan(v / 1000000) + 'jt';
            if (v >= 1000) return rapikan(v / 1000) + 'rb';
            return String(Math.round(v));
        }
        // Satu satuan untuk semua label sumbu Y (rb atau jt), jangan campur.
        function labelY(v, satuan) {
            var n = satuan === 'jt' ? v / 1000000 : v / 1000;
            return String(Math.round(n * 100) / 100).replace('.', ',') + satuan;
        }
        function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
        function niceStep(raw) {
            var pow = Math.pow(10, Math.floor(Math.log10(raw)));
            var n = raw / pow;
            var mults = [1, 1.25, 1.5, 2, 2.5, 3, 4, 5, 6, 8, 10];
            var mult = 10;
            for (var i = 0; i < mults.length; i++) { if (n <= mults[i]) { mult = mults[i]; break; } }
            return mult * pow;
        }

        fetch('/api/omset/chart?filter=minggu', {
            headers: { 'Authorization': 'Bearer ' + TOKEN, 'Accept': 'application/json' }
        }).then(function (res) {
            if (res.status === 401) return null;
            return res.json();
        }).then(function (hasil) {
            if (!hasil || !hasil.data || !hasil.data.series) return;
            var series = hasil.data.series;
            var container = document.getElementById('chartContainer');
            var emptyEl = document.getElementById('chartEmpty');
            if (!container) return;

            var maxTotal = Math.max.apply(null, series.map(function (b) { return b.total || 0; }).concat([0]));
            if (maxTotal === 0) {
                container.innerHTML = '';
                var g0 = document.getElementById('chartGrid');
                var y0 = document.getElementById('chartYAxis');
                var x0 = document.getElementById('chartXLabels');
                if (g0) g0.innerHTML = '';
                if (y0) y0.innerHTML = '';
                if (x0) x0.innerHTML = '';
                if (emptyEl) emptyEl.style.display = '';
                return;
            }
            if (emptyEl) emptyEl.style.display = 'none';

            var rpFull = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 });
            var step = niceStep(Math.max(1, maxTotal / 4));
            var top = step * 4;
            var unitY = Math.max(1, top) >= 1000000 ? 'jt' : 'rb';

            var gridEl = document.getElementById('chartGrid');
            var yAxisEl = document.getElementById('chartYAxis');
            if (gridEl && yAxisEl) {
                var gridHtml = '', yHtml = '';
                for (var i = 0; i <= 4; i++) {
                    var val = step * i;
                    var pct = (val / top) * 100;
                    gridHtml += '<div class="chart-gridline' + (i === 0 ? ' base' : '') + '" style="bottom: ' + pct + '%"></div>';
                    yHtml += '<span style="bottom: ' + pct + '%;">' + esc(i === 0 ? '0' : labelY(val, unitY)) + '</span>';
                }
                gridEl.innerHTML = gridHtml;
                yAxisEl.innerHTML = yHtml;
            }

            var sumKasir = series.reduce(function (a, b) { return a + (Number(b.total) || 0); }, 0);
            var totKasir = document.getElementById('chartTotalKasir');
            if (totKasir) totKasir.textContent = 'Total minggu ini: ' + rpFull.format(sumKasir);

            container.innerHTML = series.map(function (b) {
                var h = Math.max(4, Math.round(((b.total || 0) / top) * 100));
                return '<div class="chart-bar-wrapper' + ((b.total||0) > 0 ? '' : ' kosong') + '" title="' + esc(b.label) + ': ' + rpFull.format(b.total || 0) + ' (' + (+b.jumlah_transaksi || 0) + ' transaksi)">'
                    + '<small class="chart-val" style="bottom: ' + h + '%;">' + esc((b.total || 0) > 0 ? shortRp(b.total) : '0') + '</small>'
                    + '<div class="chart-bar" style="height: ' + h + '%;"></div>'
                    + '</div>';
            }).join('');

            var xEl = document.getElementById('chartXLabels');
            if (xEl) {
                xEl.innerHTML = series.map(function (b) { return '<small>' + esc(b.label) + '</small>'; }).join('');
            }
        }).catch(function () { /* API mati: grafik kosong */ });

    // Logout handler for dropdown
    (function () {
        var t = localStorage.getItem('annur_token');
        if (!t) return;
        var btn = document.getElementById('btnLogoutKasir');
        if (!btn) return;
        btn.addEventListener('click', function () {
            fetch('/api/logout', { method: 'POST', headers: { 'Authorization': 'Bearer ' + t, 'Accept': 'application/json' } })
                .catch(function () {})
                .finally(function () {
                    localStorage.removeItem('annur_token');
                    localStorage.removeItem('annur_user');
                    window.location.href = '/login';
                });
        });
    })();
    })();
    </script>
</body>
</html>