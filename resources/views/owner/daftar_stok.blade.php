<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar & Cek Stok - Manajemen Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Latar belakang diset via JS dari data-bg di body — sengaja tidak pakai
           echo Blade di dalam style block supaya linter CSS editor tidak error. */
        .badge-stok-aman { background-color: #E8F5E9; color: #2E7D32; border: 1px solid #A5D6A7; }
        .badge-stok-menipis { background-color: #FFF8E1; color: #B8860B; border: 1px solid var(--gold-border); }
        .badge-stok-habis { background-color: #FFEBEE; color: #C62828; border: 1px solid #EF9A9A; }
    </style>
</head>
<body data-bg="{{ asset('aset/bg.jpg') }}" data-login-url="{{ route('login') }}" data-stok-url="{{ route('owner.stok') }}">

<div class="app-container">
    <!-- Header -->
    <header class="app-header px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
        <div class="d-flex align-items-center gap-3">
            <button class="btn wf-btn-light px-3 py-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <h5 class="mb-0 fw-bold" style="color: var(--text-dark);">Manajemen Stok & Inventaris</h5>
                <small style="color: var(--text-muted);">Daftar & Cek Stok Varian Produk</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="stok_masuk.php" class="btn wf-btn-dark px-3 py-2">
                <i class="bi bi-plus-circle me-1"></i> Stok Masuk
            </a>
            <a href="{{ route('owner.stok-keluar') }}" class="btn wf-btn-light px-3 py-2">
                <i class="bi bi-dash-circle me-1"></i> Stok Keluar
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="p-4 flex-grow-1">
        <!-- Ringkasan Stok (diisi dari GET /api/stocks -> data.summary) -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Total Varian Aktif</small>
                        <h4 class="mb-0 fw-bold mt-1" id="cardTotalVarian">-</h4>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: var(--gold-soft-bg); color: var(--gold-primary);">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Stok Menipis (&le; batas minimum)</small>
                        <h4 class="mb-0 fw-bold mt-1" style="color: var(--gold-hover);" id="cardMenipis">-</h4>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: #FFF8E1; color: var(--gold-hover);">
                        <i class="bi bi-exclamation-triangle fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Stok Habis (0)</small>
                        <h4 class="mb-0 fw-bold mt-1 text-danger" id="cardHabis">-</h4>
                    </div>
                    <div class="p-3 rounded-3 bg-danger-subtle text-danger">
                        <i class="bi bi-x-octagon fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Barang Keluar / Masuk (dari stock_mutations, Issue #26) -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Total Barang Keluar</small>
                        <h4 class="mb-0 fw-bold mt-1 text-danger" id="cardTotalKeluar">-</h4>
                    </div>
                    <div class="p-3 rounded-3 bg-danger-subtle text-danger">
                        <i class="bi bi-box-arrow-up fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Total Barang Masuk</small>
                        <h4 class="mb-0 fw-bold mt-1" style="color: #2E7D32;" id="cardTotalMasuk">-</h4>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: #E8F5E9; color: #2E7D32;">
                        <i class="bi bi-box-arrow-in-down fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="wf-box-solid p-3 mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group wf-box-solid px-3 py-1">
                        <span class="input-group-text bg-transparent border-0" style="color: var(--gold-primary);">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchStok" class="form-control wf-input-custom" placeholder="Cari nama produk, SKU, atau ukuran...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filterStatus" class="form-select wf-box-solid py-2" style="font-size: 14px;">
                        <option value="all">Semua Status Stok</option>
                        <option value="aman">Stok Aman</option>
                        <option value="menipis">Stok Menipis</option>
                        <option value="habis">Stok Habis</option>
                    </select>
                </div>
                <div class="col-md-3 text-md-end">
                    <a href="stok_opname.php" class="btn wf-btn-light w-100 py-2">
                        <i class="bi bi-clipboard-check me-1"></i> Opname & Mutasi
                    </a>
                </div>
            </div>
        </div>

        <!-- Tabel Stok -->
        <div class="wf-box-solid p-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="tabelStok">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--gold-border); color: var(--text-muted); font-size: 13px;">
                            <th>SKU / BARCODE</th>
                            <th>NAMA PRODUK</th>
                            <th>VARIAN / UKURAN</th>
                            <th>STOK TERSEDIA</th>
                            <th>STATUS</th>
                            <th class="text-end">AKSI CEPAT</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 14px;" id="tbodyStok">
                        <tr id="rowLoading">
                            <td colspan="6" class="text-center py-4" style="color: var(--text-muted);">
                                <span class="spinner-border spinner-border-sm me-2"></span> Memuat data stok...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Sidebar Navigation -->
<div class="offcanvas offcanvas-start offcanvas-sidebar" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header border-bottom" style="border-color: var(--gold-border) !important;">
        <h6 class="offcanvas-title fw-bold" style="color: var(--gold-primary);">MENU INVENTARIS</h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <a href="{{ route('owner.dashboard') }}" class="nav-link-wf"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('owner.produk') }}" class="nav-link-wf"><i class="bi bi-bag"></i> Kelola Produk</a>
        <hr style="border-color: var(--gold-border);">
        <a href="{{ route('owner.stok') }}" class="nav-link-wf active"><i class="bi bi-boxes"></i> Daftar & Cek Stok</a>
        <a href="stok_masuk.php" class="nav-link-wf"><i class="bi bi-box-arrow-in-down"></i> Stok Masuk</a>
        <a href="{{ route('owner.stok-keluar') }}" class="nav-link-wf"><i class="bi bi-box-arrow-up"></i> Stok Keluar</a>
        <a href="stok_opname.php" class="nav-link-wf"><i class="bi bi-clipboard-check"></i> Stok Opname & Mutasi</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Issue #25 — Daftar & Cek Stok.
    // Data diambil dari GET /api/stocks (Bearer token dari localStorage, diset
    // oleh halaman login). Kolom tabel dan kartu ringkasan diisi dari JSON itu,
    // bukan angka statis lagi.
    const searchInput = document.getElementById('searchStok');
    const filterSelect = document.getElementById('filterStatus');
    const tbody = document.getElementById('tbodyStok');

    const LABEL_STATUS = { aman: 'Stok Aman', menipis: 'Menipis', habis: 'Habis' };
    const KELAS_BADGE = { aman: 'badge-stok-aman', menipis: 'badge-stok-menipis', habis: 'badge-stok-habis' };
    const KELAS_STOK = { aman: 'fw-bold', menipis: 'fw-bold', habis: 'fw-bold text-danger' };

    let stokList = [];

    // URL Blade dibaca dari data-* di body, bukan ditulis langsung di dalam
    // script/style block — editor VS Code tidak mengenal Blade, jadi echo
    // Blade di dalam JS/CSS dianggap syntax error padahal hasilnya benar.
    const LOGIN_URL = document.body.dataset.loginUrl;

    document.body.style.background =
        'linear-gradient(rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.65)), '
        + 'url("' + document.body.dataset.bg + '") no-repeat center center fixed';
    document.body.style.backgroundSize = 'cover';

    function esc(teks) {
        return String(teks ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        })[c]);
    }

    function renderRingkasan(summary) {
        document.getElementById('cardTotalVarian').textContent = summary.total_item + ' Varian';
        document.getElementById('cardMenipis').textContent = summary.low_stock_count + ' Varian';
        document.getElementById('cardHabis').textContent = summary.out_of_stock_count + ' Varian';
        document.getElementById('cardTotalKeluar').textContent = (summary.total_keluar ?? 0) + ' Unit';
        document.getElementById('cardTotalMasuk').textContent = (summary.total_masuk ?? 0) + ' Unit';
    }

    function renderTabel() {
        const keyword = searchInput.value.toLowerCase().trim();
        const status = filterSelect.value;

        const tampil = stokList.filter(item => {
            const teks = [item.sku, item.product_name, item.variant_label].join(' ').toLowerCase();
            const cocokText = keyword === '' || teks.includes(keyword);
            const cocokStatus = status === 'all' || item.status === status;
            return cocokText && cocokStatus;
        });

        if (tampil.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4" style="color: var(--text-muted);">'
                + 'Tidak ada stok yang cocok.</td></tr>';
            return;
        }

        tbody.innerHTML = tampil.map(item => {
            const aksi = item.status === 'habis'
                ? '<a href="stok_masuk.php" class="btn btn-sm wf-btn-dark" title="Restock"><i class="bi bi-plus-circle me-1"></i>Restock</a>'
                : '<a href="stok_masuk.php" class="btn btn-sm wf-btn-light me-1" title="Tambah Stok"><i class="bi bi-plus"></i></a>'
                  + '<a href="/owner/stok-keluar" class="btn btn-sm wf-btn-light" title="Kurangi Stok"><i class="bi bi-dash"></i></a>';

            const gayaWarna = item.status === 'menipis' ? ' style="color: var(--gold-hover);"' : '';

            return '<tr data-status="' + esc(item.status) + '">'
                + '<td class="fw-semibold">' + esc(item.sku) + '</td>'
                + '<td>' + esc(item.product_name) + '</td>'
                + '<td>' + esc(item.variant_label) + '</td>'
                + '<td class="' + KELAS_STOK[item.status] + '"' + gayaWarna + '>' + esc(item.stock) + '</td>'
                + '<td><span class="badge rounded-pill px-3 py-2 ' + KELAS_BADGE[item.status] + '">'
                  + LABEL_STATUS[item.status] + '</span></td>'
                + '<td class="text-end">' + aksi + '</td>'
                + '</tr>';
        }).join('');
    }

    async function muatStok() {
        const token = localStorage.getItem('annur_token');

        if (!token) {
            window.location.href = LOGIN_URL;
            return;
        }

        try {
            const res = await fetch('/api/stocks?per_page=100', {
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
            });

            // Token kedaluwarsa / tidak valid -> balik ke login
            if (res.status === 401) {
                localStorage.removeItem('annur_token');
                localStorage.removeItem('annur_user');
                window.location.href = LOGIN_URL;
                return;
            }

            const hasil = await res.json();
            stokList = hasil.data.stocks;
            renderRingkasan(hasil.data.summary);
            renderTabel();
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-danger">'
                + 'Gagal memuat data stok. Coba muat ulang halaman.</td></tr>';
        }
    }

    searchInput.addEventListener('input', renderTabel);
    filterSelect.addEventListener('change', renderTabel);

    // Pendalaman dari kartu dashboard: /owner/stok?status=menipis|habis|aman
    // langsung memilih dropdown filterStatus.
    const statusDariUrl = new URLSearchParams(window.location.search).get('status');
    if (statusDariUrl && ['aman', 'menipis', 'habis'].includes(statusDariUrl)) {
        filterSelect.value = statusDariUrl;
    }

    muatStok();
</script>
</body>
</html>