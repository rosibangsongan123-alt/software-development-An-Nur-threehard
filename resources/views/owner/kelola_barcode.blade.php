<?php
// Halaman Kelola Barcode Owner - Toko Sepatu An-Nur
// Data diambil dari API /api/products?with_variants=1 (Bearer token di localStorage).
// QR persegi: login di kasir scan simbol persegi, kode SKU yang diterjemah (annur_keranjang + redirect bayar).
// Kasir scan barcode ini di halaman Pindai Barcode -> otomatis masuk ke keranjang.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Barcode - Toko Sepatu AN-NUR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
    #labelPrintWrap { display: none !important; }
    #modalBarcodeBig .modal-content { background: #fff !important; }
    #modalBarcodeBig .barcode-big-click { cursor: pointer; }
    @media print {
      html, body { margin: 0 !important; padding: 0 !important; }
      body * { visibility: hidden !important; }
      #labelPrintWrap, #labelPrintWrap * { visibility: visible !important; }
      #labelPrintWrap { display: block !important; position: relative !important; width: 100% !important; min-height: 100vh !important; background: #fff !important; padding: 24px !important; box-sizing: border-box !important; overflow: visible !important; }
      #printBc { visibility: visible !important; display: block !important; width: 300px !important; height: 300px !important; overflow: visible !important; }
      #printBc * { visibility: visible !important; }
      #printBc img, #printBc canvas, #printBc table { width: 300px !important; height: 300px !important; }
      #modalBc img, #modalBc canvas, #modalBc table { width: 360px !important; height: 360px !important; image-rendering: pixelated; }
      .qr-box img, .qr-box canvas { width: 100% !important; height: 100% !important; image-rendering: pixelated; }
    }
    </style>
</head>
<body class="min-vh-100 m-0" data-login-url="{{ route('login') }}">
    <div class="w-100 min-vh-100 d-flex flex-column bg-transparent">
        <!-- HEADER -->
        <header class="app-header d-flex justify-content-between align-items-center px-4 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px);">
            <div class="d-flex align-items-center gap-3">
                <button class="wf-btn-light p-0 d-flex align-items-center justify-content-center shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOwner" aria-controls="sidebarOwner" style="width: 42px; height: 42px;">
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
                <a href="{{ route('owner.dashboard') }}" class="wf-btn-light p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-sm" style="width: 42px; height: 42px;" title="Kembali ke Dashboard">
                    <i class="bi bi-house-door fs-5"></i>
                </a>
                <div class="vr mx-1 my-auto" style="height: 24px;"></div>
                <div class="wf-box px-3 py-2 bg-white text-dark fw-bold shadow-sm rounded-3 border" style="font-size: 12px; border-color: var(--gold-border) !important;">
                    <i class="bi bi-person-fill me-1 text-warning"></i> <span id="namaUser">Owner</span>
                </div>
            </div>
        </header>
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container-fluid" style="max-width: 1400px;">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
                <div>
                    <h3 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Kelola Barcode</h3>
                    <p class="text-muted mb-0 small">Buat cetak label barcode dari setiap varian (SKU). Kasir scan di halaman Pindai Barcode supaya produk langsung masuk ke keranjang.</p>
                </div>
                <a href="{{ route('kasir.barcode') }}" class="btn wf-btn-dark px-4 py-2 fw-bold text-white shadow-sm rounded-pill d-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-in-right"></i> Buka Pindai Barcode (Kasir)
                </a>
            </div>
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3" style="gap: 12px;">
                <div class="d-flex align-items-center gap-2">
                    <input type="text" id="inputCariBarcode" class="form-control wf-input shadow-none" placeholder="Cari SKU / nama produk..." style="max-width: 320px;">
                </div>
                <div class="text-end w-100 text-sm-end mt-2 mt-sm-0">
                    <span class="badge bg-light text-dark border px-3 py-1" id="jmlVarian" style="border-color: var(--gold-border) !important;">0 varian</span>
                </div>
            </div>
            <div class="row g-3" id="daftarBarcode"></div>
            <div id="alertBarcode" class="alert alert-danger mt-3 d-none"></div>

            <div id="labelPrintWrap" class="no-print">
              <div class="container py-4">
                <h3 class="fw-bold mb-3 text-center">AN-NUR</h3>
                <p class="text-center fw-bold fs-5 mb-4" id="printSku"></p>
                <div class="d-flex justify-content-center mb-3"><div class="bc qr-box" id="printBc" style="width:300px;height:300px;"></div></div>
                <p class="text-center small text-muted" id="printNote">Scan di halaman Kasir, produk otomatis masuk ke keranjang.</p>
              </div>
            </div>
        </main>

        <div class="modal fade no-print" id="modalBarcodeBig" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border" style="border-color: var(--gold-border) !important;">
              <div class="modal-header border-bottom" style="border-color: var(--gold-border) !important;">
                <h5 class="modal-title fw-bold" id="modalBarcodeTitle">Barcode</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body text-center">
                <div id="modalBc" style="width:360px; max-width:100%; height:360px; margin:0 auto;"></div>
                <div class="text-muted small mt-3" id="modalBarcodeInfo"></div>
              </div>
              <div class="modal-footer border-top" style="border-color: var(--gold-border) !important;">
                <button type="button" class="btn btn-secondary px-3 py-2 fw-bold" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn wf-btn-dark px-4 py-2 fw-bold text-white rounded-pill" id="btnCetakDariModal"><i class="bi bi-printer me-1"></i> Cetak Label</button>
              </div>
            </div>
          </div>
        </div>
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
                    <a href="{{ route('owner.dashboard') }}" class="nav-link-wf"><i class="bi bi-grid-1x2-fill fs-5"></i> <span>Dashboard</span></a>
                    <a href="{{ route('owner.produk') }}" class="nav-link-wf"><i class="bi bi-box-seam fs-5"></i> <span>Kelola Produk</span></a>
                    <a href="{{ route('owner.akun') }}" class="nav-link-wf"><i class="bi bi-people-fill fs-5"></i> <span>Kelola Akun</span></a>
                    <a href="{{ route('owner.stok') }}" class="nav-link-wf"><i class="bi bi-boxes fs-5"></i> <span>Daftar &amp; Cek Stok</span></a>
                    <a href="{{ route('owner.barcode') }}" class="nav-link-wf active"><i class="bi bi-upc-scan fs-5"></i> <span>Kelola Barcode</span></a>
                    <a href="{{ route('owner.total_omset') }}" class="nav-link-wf"><i class="bi bi-wallet2 fs-5"></i> <span>Total Omset</span></a>
                    <a href="{{ route('owner.cabang') }}" class="nav-link-wf"><i class="bi bi-shop fs-5"></i> <span>Kelola Cabang</span></a>
                </div>
                <div class="pt-3 border-top" style="border-color: var(--gold-border) !important;">
                    <div class="p-2.5 rounded-3 d-flex align-items-center gap-3" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border) !important;">
                        <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 44px; height: 44px;">
                            <img src="{{ asset('aset/logo.png') }}" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                        </div>
                        <div class="lh-xs">
                            <span class="text-uppercase fw-semibold text-muted d-block" style="font-size: 10px; letter-spacing: 1px;">Toko Sepatu</span>
                            <strong class="fw-bold text-dark" id="sidebarNama">Owner</strong>
                            <span class="text-muted small d-block" id="sidebarEmail">annur.owner@store.com</span>
                        </div>
                    </div>
                    <hr class="my-3">
                    <a href="{{ route('owner.profile') }}" class="nav-link-wf d-flex align-items-center gap-2"><i class="bi bi-person-circle fs-5"></i> <span>Lihat Profil</span></a>
                    <button type="button" class="nav-link-wf d-flex align-items-center gap-2 text-danger fw-bold" id="btnLogoutSidebar"><i class="bi bi-box-arrow-right fs-5"></i> <span>Keluar</span></button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const TOKEN = localStorage.getItem('annur_token') || '';
        const LOGIN_URL = document.body.dataset.loginUrl;
        const grid = document.getElementById('daftarBarcode');
        const jmlEl = document.getElementById('jmlVarian');
        const alertEl = document.getElementById('alertBarcode');
        function esc(s) { return String(s ?? '').replace(/[&<>\"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
        function tampilPesan(pesan, jenis) {
            alertEl.textContent = pesan;
            alertEl.className = 'alert alert-' + (jenis || 'danger') + ' mt-3';
            alertEl.classList.remove('d-none');
        }
        async function muatBarcode() {
            if (!TOKEN) { window.location.href = LOGIN_URL; return; }
            grid.innerHTML = '<div class="col-12 text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span> Memuat varian...</div>';
            tampilPesan('', '');
            try {
                const hasil = await fetch('/api/products?per_page=100&with_variants=1', {
                    headers: { 'Authorization': 'Bearer ' + TOKEN, 'Accept': 'application/json' }
                });
                if (hasil.status === 401) {
                    localStorage.removeItem('annur_token');
                    localStorage.removeItem('annur_user');
                    window.location.href = LOGIN_URL;
                    return;
                }
                const data = await hasil.json();
                const produkList = (data.data && data.data.products) ? data.data.products : [];
                let varianList = [];
                produkList.forEach(function (p) {
                    (p.variants || p.varian || []).forEach(function (v) {
                        varianList.push({ produk: p, varian: v });
                    });
                });
                jmlEl.textContent = varianList.length + ' varian';
                const input = document.getElementById('inputCariBarcode');
                input.addEventListener('input', function () {
                    const kata = input.value.toLowerCase().trim();
                    renderGrid(varianList.filter(function (x) {
                        const sku = (x.varian.sku || '').toLowerCase();
                        const nama = (x.produk.name || '').toLowerCase();
                        return sku.includes(kata) || nama.includes(kata);
                    }));
                });
                renderGrid(varianList);
            } catch (e) {
                grid.innerHTML = '<div class="col-12 text-center py-4 text-danger">' + esc(e.message) + '</div>';
                tampilPesan('Gagal memuat data varian.');
            }
        }
        function makeQR(el, text, size) {
          if (!el || typeof QRCode === 'undefined') return;
          el.innerHTML = '';
          new QRCode(el, { text: text || '', width: size || 150, height: size || 150, colorDark: '#000000', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
        }
        function renderGrid(list) {
            grid.innerHTML = list.map(function (x) {
                const p = x.produk;
                const v = x.varian;
                const sku = esc(v.sku || '-');
                const harga = Number(v.price || 0).toLocaleString('id-ID', { minimumFractionDigits: 0 });
                const warna = esc(v.color || '-');
                const ukuran = esc(v.size || '-');
                const stok = Number(v.stock ?? 0);
                return '' +
                '<div class="col-6 col-sm-4 col-md-3 col-lg-2">' +
                '  <div class="wf-box-solid p-3 h-100 d-flex flex-column text-center shadow-sm border" style="border-color: var(--gold-border) !important;">' +
                '    <div class="wf-box bg-white mb-2 d-flex align-items-center justify-content-center barcode-big-click" role="button" title="Klik untuk lihat barcode besar" data-bs-toggle="modal" data-bs-target="#modalBarcodeBig" data-sku="' + sku + '" data-name="' + esc(p.name || 'Produk') + '" data-size="' + ukuran + '" data-color="' + warna + '" data-stock="' + stok + '" data-price="Rp ' + harga + '" style="width: 150px; height: 150px; margin: 0 auto; border: 1px solid var(--gold-border); overflow: hidden; cursor: zoom-in;">' +
                '      <div class="qr-box" id="bc-' + v.id + '" style="width:130px; height:130px;"></div>' +
                '    </div>' +
                '    <small class="text-muted fw-bold d-block mb-1">' + sku + '</small>' +
                '    <div class="text-dark fw-bold mb-1">' + esc(p.name || 'Produk') + '</div>' +
                '    <span class="badge bg-light text-dark mb-2 d-inline-block" style="border-color: var(--gold-border); font-size: 11px;">' + ukuran + ' / ' + warna + ' · Stok ' + stok + '</span>' +
                '    <strong class="fw-bold d-block mb-2" style="color: var(--gold-hover); font-size: 13px;">Rp ' + harga + '</strong>' +
                '    <button type="button" class="btn wf-btn-dark w-100 py-2 fw-bold text-white shadow-sm rounded-pill" onclick="cetakBarcode(' + v.id + ', \'' + sku.replace(/'/g, '') + '\')">' +
                '      <i class="bi bi-printer me-1"></i> Cetak Label' +
                '    </button>' +
                '  </div>' +
                '</div>';
            }).join('') || '<div class="col-12 text-center py-5 text-muted">Tidak ada varian dengan SKU.<br><small>Buat produk &amp; varian di Kelola Produk terlebih dahulu.</small></div>';
            list.forEach(function (x) {
                try { makeQR(document.getElementById('bc-' + x.varian.id), (x.varian.sku || ''), 130); } catch (e) { console.error('QR gagal render', x.varian.id, e); }
            });
        }
        function cetakBarcode(varianId, sku) {
            var wrap = document.getElementById('labelPrintWrap');
            var skuEl = document.getElementById('printSku');
            skuEl.textContent = sku;
            wrap.style.display = 'block';
            try { makeQR(document.getElementById('printBc'), sku, 300); } catch(e){}
            setTimeout(function(){
                window.print();
                setTimeout(function(){ wrap.style.display = 'none'; }, 700);
            }, 600);
        }

        let currentModalSku = '';
        document.addEventListener('click', function (ev) {
            var el = ev.target.closest && ev.target.closest('.barcode-big-click');
            if (el) {
                var sku = el.getAttribute('data-sku') || '';
                currentModalSku = sku;
                document.getElementById('modalBarcodeTitle').textContent = (el.getAttribute('data-name') || 'Barcode') + ' — ' + sku;
                document.getElementById('modalBarcodeInfo').innerHTML = '<strong>' + esc(sku) + '</strong><br>' +
                    esc(el.getAttribute('data-name') || '') + '<br>' +
                    esc(el.getAttribute('data-size') || '') + ' / ' + esc(el.getAttribute('data-color') || '') + ' · Stok ' + esc(el.getAttribute('data-stock') || '') + '<br>' +
                    esc(el.getAttribute('data-price') || '');
                try { makeQR(document.getElementById('modalBc'), sku, 360); } catch(e) { console.error('Modal QR gagal', e); }
            }
        });
        (function(){
            var btn = document.getElementById('btnCetakDariModal');
            if (btn) btn.addEventListener('click', function () { cetakBarcode(0, currentModalSku); });
            else document.addEventListener('DOMContentLoaded', function(){ var b=document.getElementById('btnCetakDariModal'); if(b) b.addEventListener('click', function(){ cetakBarcode(0, currentModalSku);}); });
        })();
        (function () {
            if (!TOKEN) return;
            fetch('/api/me', { headers: { 'Authorization': 'Bearer ' + TOKEN, 'Accept': 'application/json' } })
                .then(function (res) { return res.json(); })
                .then(function (hasil) {
                    if (hasil && hasil.data && hasil.data.user) {
                        var u = hasil.data.user;
                        ['namaUser','sidebarNama'].forEach(function (id) {
                            var el = document.getElementById(id);
                            if (el) el.textContent = u.name || 'Owner';
                        });
                        var elEmail = document.getElementById('sidebarEmail');
                        if (elEmail) elEmail.textContent = u.email || '-';
                    }
                }).catch(function () {});
        })();
        (function () {
            var btn = document.getElementById('btnLogoutSidebar');
            if (!btn) return;
            btn.addEventListener('click', function () {
                fetch('/api/logout', { method: 'POST', headers: { 'Authorization': 'Bearer ' + TOKEN, 'Accept': 'application/json' } })
                    .catch(function () {})
                    .finally(function () {
                        localStorage.removeItem('annur_token');
                        localStorage.removeItem('annur_user');
                        window.location.href = LOGIN_URL;
                    });
            });
        })();
        muatBarcode();
    </script>
</body>
</html>
