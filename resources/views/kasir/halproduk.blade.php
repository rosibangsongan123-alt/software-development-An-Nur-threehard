<?php
// Halaman Daftar Produk Kasir - Toko Sepatu An-Nur (lihat saja, tanpa tombol tambah)
// Grid bergambar sama seperti versi sebelumnya; data dari API /api/stocks.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Toko Sepatu AN-NUR</title>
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
    <style>
        /* Styling khusus tombol kategori aktif berwarna hitam */
        .btn-category-active {
            background-color: #2B2823 !important;
            color: #ffffff !important;
            border-color: #2B2823 !important;
        }
        .btn-category-active:hover {
            background-color: #403b34 !important;
            color: #ffffff !important;
        }
    </style>
</head>
<body class="min-vh-100 m-0">
    <!-- Pembungkus utama dibuat transparan penuh agar background body terlihat -->
    <div class="w-100 min-vh-100 d-flex flex-column bg-transparent">

        <!-- HEADER -->
        <header class="app-header d-flex justify-content-between align-items-center px-4 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px);">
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
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </button>
                <div class="vr mx-1 my-auto" style="height: 24px;"></div>
                <button class="wf-btn-dark p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                    <i class="bi bi-person-fill fs-5"></i>
                </button>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container-fluid" style="max-width: 1400px;">

            <!-- Header Judul (Kasir hanya lihat, tanpa tombol tambah) -->
            <div class="mb-4">
                <h3 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Daftar Produk</h3>
                <p class="text-muted mb-0 small">Kelola dan pantau stok produk toko</p>
            </div>

            <!-- Input Pencarian -->
            <div class="input-group mb-3 wf-box-solid p-1 bg-white shadow-sm">
                <span class="input-group-text bg-transparent border-0 text-dark ps-3">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="inputCari" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari nama produk, SKU..." style="font-size: 14px;">
            </div>

            <!-- Filter Kategori (Tombol Aktif Berwarna Hitam) -->
            <div class="d-flex gap-2 mb-4 overflow-auto pb-1" style="white-space: nowrap;">
                <button data-cat="" class="btn btn-category-active btn-sm rounded-pill px-4 fw-bold shadow-sm">Semua</button>
                <button data-cat="sepatu" class="btn wf-btn-light btn-sm rounded-pill px-4 fw-bold shadow-sm">Sepatu</button>
                <button data-cat="sandal" class="btn wf-btn-light btn-sm rounded-pill px-4 fw-bold shadow-sm">Sandal</button>
                <button data-cat="aksesoris" class="btn wf-btn-light btn-sm rounded-pill px-4 fw-bold shadow-sm">Aksesoris</button>
            </div>

            <!-- GRID PRODUK (diisi lewat JS dari /api/stocks) -->
            <div class="row g-3" id="gridProduk"></div>
            <div class="text-center text-muted small py-3" id="gridEmpty" style="display:none;">Belum ada produk.</div>
        </main>
    </div>

    <!-- OFFCANVAS SIDEBAR -->
    <div class="offcanvas offcanvas-start offcanvas-sidebar bg-white" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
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
                    <a href="{{ route('kasir.dashboard') }}" class="nav-link-wf">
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
                    <a href="{{ route('kasir.produk') }}" class="nav-link-wf active">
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
                        <strong class="d-block fw-bold text-dark" id="namaKasir" style="font-size: 13px;">Petugas Kasir</strong>
                        <small class="text-muted" style="font-size: 11px;">Kediri (Pusat)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        'use strict';

        var token = localStorage.getItem('annur_token');
        if (!token) {
            window.location.href = '/login';
            return;
        }

        var user = {};
        try { user = JSON.parse(localStorage.getItem('annur_user') || '{}'); } catch (e) { user = {}; }
        if (user && user.name) {
            document.querySelector('#namaKasir').textContent = user.name;
        }

        function esc(s) {
            return String(s === null || s === undefined ? '' : s)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        function rupiah(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        }

        var grid = document.getElementById('gridProduk');
        var emptyEl = document.getElementById('gridEmpty');
        var inputCari = document.getElementById('inputCari');
        var q = '';
        var cat = '';

        function render(list) {
            if (!list.length) {
                grid.innerHTML = '';
                emptyEl.style.display = '';
                return;
            }
            emptyEl.style.display = 'none';
            grid.innerHTML = list.map(function (s) {
                var label = esc(s.product_name || '-')
                    + (((s.size || '') + (s.color || '')) ? '<small class="text-muted d-block">' + esc(s.variant_label || ((s.color || '') + ' ' + (s.size || ''))) + '</small>' : '');
                return '<div class="col-6 col-md-4 col-lg-3">'
                    + '<div class="wf-box-solid p-3 h-100 d-flex flex-column justify-content-between bg-white shadow-sm">'
                        + '<div>'
                            + '<div class="wf-box rounded-3 d-flex align-items-center justify-content-center text-muted mb-2 bg-light border overflow-hidden" style="height: 120px; font-size: 11px;">'
                            + (s.photo_path ? '<img src="' + esc(s.photo_path) + '" alt="Foto produk" class="w-100 h-100 object-fit-cover">' : '[ GAMBAR ]')
                            + '</div>'
                            + '<span class="fw-bold d-block mb-1 text-dark" style="font-size: 13px; line-height: 1.3;">' + label + '</span>'
                        + '</div>'
                        + '<div class="mt-2">'
                            + '<strong class="d-block text-dark" style="font-size: 14px;">' + rupiah(s.price) + '</strong>'
                            + '<small class="fw-bold text-muted" style="font-size: 11px;">Stok: ' + (s.stock || 0) + ' &middot; ' + esc(s.sku || '') + '</small>'
                        + '</div>'
                    + '</div></div>';
            }).join('');
        }

        function load() {
            var url = '/api/stocks?per_page=100' + (q ? '&search=' + encodeURIComponent(q) : '');
            fetch(url, { headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' } })
                .then(function (r) {
                    if (r.status === 401) {
                        localStorage.removeItem('annur_token');
                        localStorage.removeItem('annur_user');
                        window.location.href = '/login';
                        throw new Error('Sesi berakhir.');
                    }
                    return r.json();
                })
                .then(function (hasil) {
                    if (!hasil.success) { render([]); return; }
                    var stocks = hasil.data.stocks || [];
                    if (cat) {
                        stocks = stocks.filter(function (s) {
                            return String(s.product_name || '').toLowerCase().indexOf(cat) !== -1;
                        });
                    }
                    render(stocks);
                })
                .catch(function () { render([]); });
        }

        var timerCari = null;
        inputCari.addEventListener('input', function () {
            clearTimeout(timerCari);
            var input = this;
            timerCari = setTimeout(function () { q = input.value.trim(); load(); }, 350);
        });

        document.querySelectorAll('[data-cat]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('[data-cat]').forEach(function (b) {
                    b.classList.remove('btn-category-active');
                    b.classList.add('wf-btn-light');
                });
                this.classList.add('btn-category-active');
                this.classList.remove('wf-btn-light');
                cat = this.dataset.cat || '';
                load();
            });
        });

        load();
    })();
    </script>
</body>
</html>
