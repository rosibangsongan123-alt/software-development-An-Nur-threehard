<?php
// Halaman Daftar Produk Kasir - Toko Sepatu An-Nur (lihat saja, tanpa tambah/edit/hapus)
// Data diambil dari API /api/products dan /api/product-variants (Issue #8)
// memakai Bearer token di localStorage.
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
</head>
<body class="min-vh-100 m-0">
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
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
                <div>
                    <h3 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Daftar Produk</h3>
                    <p class="text-muted mb-0 small">Lihat produk beserta varian (ukuran / warna), harga, dan stoknya</p>
                </div>
                </div>

            <!-- Pesan status -->
            <div id="alertBox" class="alert py-2 px-3 mb-3 d-none" style="font-size: 13px;" role="alert"></div>

            <!-- Pencarian -->
            <div class="wf-box-solid p-3 mb-3 bg-white shadow-sm rounded-4 d-flex flex-column flex-sm-row gap-2 align-items-sm-center">
                <div class="d-flex align-items-center px-3 py-1 bg-white flex-grow-1 wf-box-solid">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="inputCari" class="form-control wf-input-custom py-2 border-0 shadow-none bg-transparent" placeholder="Cari nama produk, deskripsi, atau kategori..." style="font-size: 13px;">
                </div>
                <div class="form-check form-switch mb-0 ms-sm-2">
                    <input class="form-check-input" type="checkbox" id="cekNonaktif" checked>
                    <label class="form-check-label fw-bold" for="cekNonaktif" style="font-size: 12px;">Tampilkan nonaktif</label>
                </div>
            </div>

            <!-- Daftar produk (diisi lewat JS dari /api/products) -->
            <div id="daftarProduk" class="mb-4">
                <div class="wf-box-solid p-4 bg-white shadow-sm rounded-4 text-center text-muted">
                    <span class="spinner-border spinner-border-sm me-2"></span> Memuat data produk...
                </div>
            </div>

            <div class="d-grid mt-2 mb-5">
                <a href="{{ route('kasir.dashboard') }}" class="btn wf-btn-dark py-3 text-decoration-none text-center fw-bold shadow-sm rounded-4" style="font-size: 14px;">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </main>
    </div>

    <!-- SIDEBAR OWNER -->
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

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    (function () {
        'use strict';

        // ---------- Sesi ----------
        const token = localStorage.getItem('annur_token');
        if (!token) {
            window.location.href = '/login';
            return;
        }

        const user = JSON.parse(localStorage.getItem('annur_user') || '{}');
        if (user && user.name) {
            var elNama = document.querySelector('#namaKasir');
            if (elNama) { elNama.textContent = user.name; }
        }

        // Tulis/hapus produk & varian hanya boleh Owner (backend balas 403 untuk Kasir).
        const isOwner = false; // Kasir hanya lihat: tombol tambah/edit/hapus tidak dirender

        // ---------- Util ----------
        const daftarProdukEl = document.querySelector('#daftarProduk');
        const alertBox = document.querySelector('#alertBox');
        const inputCari = document.querySelector('#inputCari');
        const cekNonaktif = document.querySelector('#cekNonaktif');

        function escapeHtml(teks) {
            return String(teks === null || teks === undefined ? '' : teks)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }

        function rupiah(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        function tampilPesan(pesan, tipe) {
            alertBox.className = 'alert py-2 px-3 mb-3 alert-' + (tipe || 'success');
            alertBox.textContent = pesan;
            alertBox.classList.remove('d-none');
            setTimeout(function () { alertBox.classList.add('d-none'); }, 4000);
        }

        // Wrapper fetch: kirim Bearer token, tangani 401 (token habis).
        async function api(path, options) {
            const opsi = Object.assign({ method: 'GET', headers: {} }, options || {});
            opsi.headers = Object.assign({
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Authorization': 'Bearer ' + token,
            }, opsi.headers || {});

            if (opsi.body && typeof opsi.body !== 'string') {
                opsi.headers['Content-Type'] = 'application/json';
                opsi.body = JSON.stringify(opsi.body);
            }

            const respons = await fetch('/api' + path, opsi);

            if (respons.status === 401) {
                localStorage.removeItem('annur_token');
                localStorage.removeItem('annur_user');
                window.location.href = '/login';
                throw new Error('Sesi berakhir.');
            }

            let hasil = {};
            try { hasil = await respons.json(); } catch (e) { hasil = {}; }

            if (!respons.ok || hasil.success !== true) {
                const error = new Error(hasil.message || 'Terjadi kesalahan. Coba lagi.');
                error.status = respons.status;
                error.errors = hasil.errors || {};
                throw error;
            }

            return hasil;
        }

        function pesanValidasi(error) {
            if (error.errors) {
                const detail = Object.values(error.errors).flat();
                if (detail.length) { return detail.join(' '); }
            }
            return error.message;
        }

        // ---------- Data ----------
        let daftarProduk = [];

        function varianOf(produk) {
            return Array.isArray(produk.variants) ? produk.variants : [];
        }

        function totalStok(produk) {
            return varianOf(produk).reduce(function (t, v) {
                return t + (v.is_active === false ? 0 : Number(v.stock || 0));
            }, 0);
        }

        function rangeHarga(produk) {
            const harga = varianOf(produk).map(function (v) { return Number(v.price || 0); });
            if (!harga.length) { return '-'; }
            const min = Math.min.apply(null, harga);
            const maks = Math.max.apply(null, harga);
            return min === maks ? rupiah(min) : rupiah(min) + ' - ' + rupiah(maks);
        }

        // ---------- Render varian ----------
        function renderVarian(produk) {
            const varian = varianOf(produk);

            if (!varian.length) {
                return '<div class="text-muted small py-2">Belum ada varian. Klik "Varian" agar produk ini bisa dijual.</div>';
            }

            const baris = varian.map(function (v) {
                const aktif = !(v.is_active === false);
                const label = [v.size, v.color].filter(Boolean).join(' / ') || '-';
                const cabang = v.branch ? ' · ' + escapeHtml(v.branch.name) : '';
                const jumlah = Number(v.stock || 0);
                const badgeStok = '<span class="badge text-white fw-bold" style="background-color: '
                    + (jumlah <= 5 ? '#dc3545' : '#198754') + '; font-size: 11px; border-radius: 8px;">' + jumlah + '</span>';

                const aksi = isOwner
                    ? '<div class="d-flex gap-1 justify-content-end">'
                        + '<button type="button" class="btn btn-sm wf-btn-light px-2 py-1 shadow-none" data-aksi="edit-varian" data-produk="' + produk.id + '" data-id="' + v.id + '" title="Edit varian"><i class="bi bi-pencil-square"></i></button>'
                        + '<button type="button" class="btn btn-sm wf-btn-light px-2 py-1 shadow-none text-danger" data-aksi="hapus-varian" data-produk="' + produk.id + '" data-id="' + v.id + '" title="Hapus varian"><i class="bi bi-trash"></i></button>'
                      + '</div>'
                    : '<span class="text-muted">-</span>';

                return '<tr style="font-size: 13px;' + (aktif ? '' : ' opacity: 0.5;') + '">'
                    + '<td class="ps-3 py-2"><span class="fw-bold text-dark">' + escapeHtml(v.sku) + '</span>' + (aktif ? '' : ' <small class="text-muted">(nonaktif)</small>') + '</td>'
                    + '<td class="py-2 text-muted">' + escapeHtml(label) + cabang + '</td>'
                    + '<td class="py-2 text-dark fw-bold">' + rupiah(v.price) + '</td>'
                    + '<td class="py-2 text-center">' + badgeStok + '</td>'
                    + '<td class="py-2 pe-3 text-end">' + aksi + '</td>'
                    + '</tr>';
            }).join('');

            return '<div class="table-responsive bg-white rounded-3 border" style="border-color: var(--gold-border) !important;">'
                + '<table class="table table-sm align-middle mb-0">'
                + '<thead><tr style="background-color: var(--gold-soft-bg); font-size: 11px;">'
                + '<th class="ps-3 py-2 fw-bold text-uppercase">SKU</th>'
                + '<th class="py-2 fw-bold text-uppercase">Ukuran / Warna</th>'
                + '<th class="py-2 fw-bold text-uppercase">Harga</th>'
                + '<th class="py-2 fw-bold text-uppercase text-center">Stok</th>'
                + '<th class="py-2 pe-3 fw-bold text-uppercase text-end">Aksi</th>'
                + '</tr></thead><tbody>' + baris + '</tbody></table></div>';
        }

        // ---------- Render produk ----------
        function renderProduk(produk) {
            const aktif = !(produk.is_active === false);
            const badgeProduk = aktif
                ? '<span class="badge text-white fw-bold" style="background-color: #198754; font-size: 11px; border-radius: 8px;">Aktif</span>'
                : '<span class="badge text-white fw-bold" style="background-color: #6c757d; font-size: 11px; border-radius: 8px;">Nonaktif</span>';

            const tombolAksi = isOwner
                ? '<div class="d-flex flex-wrap gap-2">'
                    + '<button type="button" class="btn btn-sm wf-btn-light py-1 px-3 fw-bold text-dark d-flex align-items-center gap-1 shadow-none" data-aksi="tambah-varian" data-produk="' + produk.id + '" style="font-size: 12px;"><i class="bi bi-plus-lg text-success"></i> Varian</button>'
                    + '<button type="button" class="btn btn-sm wf-btn-light py-1 px-3 fw-bold text-dark d-flex align-items-center gap-1 shadow-none" data-aksi="edit-produk" data-produk="' + produk.id + '" style="font-size: 12px;"><i class="bi bi-pencil-fill text-warning"></i> Edit</button>'
                    + '<button type="button" class="btn btn-sm py-1 px-3 fw-bold d-flex align-items-center gap-1 shadow-none text-white" data-aksi="hapus-produk" data-produk="' + produk.id + '" style="font-size: 12px; background-color: #dc3545; border: none; border-radius: 10px;"><i class="bi bi-trash-fill"></i> Hapus</button>'
                  + '</div>'
                : '';

            return '<div class="wf-box-solid p-4 mb-3 bg-white shadow-sm rounded-4' + (aktif ? '' : ' opacity-50') + '">'
                + '<div class="d-flex justify-content-between align-items-start mb-2 gap-2">'
                    + '<div>'
                        + '<strong class="d-block text-dark fw-bold" style="font-size: 16px;">' + escapeHtml(produk.name) + '</strong>'
                        + '<small class="text-muted" style="font-size: 13px;">' + escapeHtml(produk.description || '-') + '</small>'
                    + '</div>'
                    + '<div class="d-flex flex-column align-items-end gap-1">'
                        + badgeProduk
                        + '<span class="badge px-3 py-2 text-white fw-bold shadow-sm" style="background-color: var(--text-dark); font-size: 12px; border-radius: 8px;">Stok: ' + totalStok(produk) + '</span>'
                    + '</div>'
                + '</div>'
                + '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3 mt-2 mb-3" style="border-color: var(--gold-border) !important; font-size: 14px;">'
                    + '<div class="text-muted">'
                        + '<span class="fw-bold text-dark">' + rangeHarga(produk) + '</span>'
                        + ' <span class="ms-2">| Kategori: ' + escapeHtml(produk.category || '-') + '</span>'
                        + ' <span class="ms-2">| Varian: ' + varianOf(produk).length + '</span>'
                    + '</div>'
                    + tombolAksi
                + '</div>'
                + renderVarian(produk)
                + '</div>';
        }

        // ---------- Muat data ----------
        async function muatProduk() {
            daftarProdukEl.innerHTML = '<div class="wf-box-solid p-4 bg-white shadow-sm rounded-4 text-center text-muted"><span class="spinner-border spinner-border-sm me-2"></span> Memuat data produk...</div>';

            const params = new URLSearchParams({ per_page: '100', with_variants: '1' });
            if (cekNonaktif.checked) { params.set('with_inactive', '1'); }
            const kata = inputCari.value.trim();
            if (kata) { params.set('search', kata); }

            try {
                const hasil = await api('/products?' + params.toString());
                daftarProduk = (hasil.data && hasil.data.products) ? hasil.data.products : [];

                if (!daftarProduk.length) {
                    daftarProdukEl.innerHTML = '<div class="wf-box-solid p-4 bg-white shadow-sm rounded-4 text-center text-muted">Belum ada produk.<br></div>';
                    return;
                }

                daftarProdukEl.innerHTML = daftarProduk.map(renderProduk).join('');
            } catch (error) {
                daftarProdukEl.innerHTML = '<div class="wf-box-solid p-4 bg-white shadow-sm rounded-4 text-center text-danger">' + escapeHtml(error.message) + '</div>';
            }
        }

        // ---------- Filter ----------
        let timerCari = null;
        inputCari.addEventListener('input', function () {
            clearTimeout(timerCari);
            timerCari = setTimeout(muatProduk, 350);
        });

        // ---------- Init ----------

        muatProduk();
    })();
    </script>
</body>
</html>
