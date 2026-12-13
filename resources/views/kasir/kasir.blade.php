<?php
// Halaman Kasir (Pembayaran) - Toko Sepatu An-Nur
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Toko Sepatu AN-NUR</title>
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
<body class="min-vh-100 m-0" data-login-url="{{ route('login') }}" data-transaksi-url="{{ route('kasir.transaksi') }}">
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
            <div class="mb-4">
                <h3 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Pembayaran</h3>
                <p class="text-muted mb-0 small"><i class="bi bi-geo-alt me-1"></i> Cabang: <strong>Kediri (Pusat)</strong></p>
            </div>

            <div class="row g-4">
                <!-- Kolom Kiri -->
                <div class="col-lg-7">
                    <div class="input-group mb-3 wf-box-solid p-1 bg-white shadow-sm">
                        <span class="input-group-text bg-transparent border-0 text-dark ps-3">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari produk atau scan barcode..." style="font-size: 13px;">
                        <span class="input-group-text bg-transparent border-0 text-dark pe-3">
                            <i class="bi bi-upc-scan"></i>
                        </span>
                    </div>

                    <div class="mb-2">
                        <span class="fw-bold text-dark" style="font-size: 13px;">Keranjang Belanja (<span id="jumlahKeranjang">0</span> Item)</span>
                    </div>

                    <div id="daftarKeranjang"></div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-lg-5">
                    <div class="mb-2">
                        <span class="fw-bold text-dark" style="font-size: 13px;">Metode Bayar</span>
                    </div>
                    <div class="row g-2 mb-3" id="metodeBayarRow">
                        <div class="col-6">
                            <button class="btn w-100 wf-btn-dark py-2 shadow-sm" style="font-size: 13px;">Tunai</button>
                        </div>
                        <div class="col-6">
                            <button class="btn w-100 wf-btn-light py-2 shadow-sm" style="font-size: 13px;">Transfer</button>
                        </div>
                    </div>

                    <!-- Issue #44: panel Transfer — tampil hanya saat metode Transfer dipilih.
                         Pilihan channel: QRIS, DANA, OVO, GoPay, ShopeePay, BRI, BCA, Mandiri, BNI.
                         Gambar tiap channel dibaca dari public/aset/<channel>.png,
                         mis. qris.png untuk QRIS dan dana.png untuk DANA. -->
                    <div id="panelTransfer" class="wf-box-solid p-3 mb-3 bg-white shadow-sm d-none">
                        <span class="fw-bold text-muted d-block mb-2" style="font-size: 13px;">PILIH TUJUAN TRANSFER</span>
                        <div class="row g-2" id="channelRow">
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-dark py-2 shadow-sm" data-channel="qris" style="font-size: 12px;">QRIS</button></div>
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-light py-2 shadow-sm" data-channel="dana" style="font-size: 12px;">DANA</button></div>
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-light py-2 shadow-sm" data-channel="ovo" style="font-size: 12px;">OVO</button></div>
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-light py-2 shadow-sm" data-channel="gopay" style="font-size: 12px;">GoPay</button></div>
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-light py-2 shadow-sm" data-channel="shopeepay" style="font-size: 12px;">ShopeePay</button></div>
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-light py-2 shadow-sm" data-channel="bri" style="font-size: 12px;">BRI</button></div>
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-light py-2 shadow-sm" data-channel="bca" style="font-size: 12px;">BCA</button></div>
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-light py-2 shadow-sm" data-channel="mandiri" style="font-size: 12px;">Mandiri</button></div>
                            <div class="col-4"><button type="button" class="btn w-100 wf-btn-light py-2 shadow-sm" data-channel="bni" style="font-size: 12px;">BNI</button></div>
                        </div>

                        <!-- Gambar/QR channel aktif. File: public/aset/<channel>.png
                             (qris.png, dana.png, ovo.png, gopay.png, shopeepay.png,
                              bri.png, bca.png, mandiri.png, bni.png) -->
                        <div id="panelChannel" class="text-center mt-3 d-none">
                            <span class="fw-bold text-muted d-block mb-2" style="font-size: 13px;" id="channelJudul">SCAN QRIS</span>
                            <img id="imgChannel" src="" alt=""
                                 style="max-width: 220px; width: 100%; border-radius: 10px; border: 1px solid var(--gold-border, #e5d9b8);">
                            <div id="channelTanpaGambar" class="text-danger small d-none mt-2"></div>
                        </div>

                        <div class="fw-bold text-dark text-center mt-3" style="font-size: 15px;">Total: <span id="qrisTotal">Rp 0</span></div>
                        <div class="text-muted text-center" style="font-size: 12px;">Silakan bayar sesuai pilihan di atas, lalu tekan BAYAR &amp; CETAK.</div>
                    </div>

                    <div class="wf-box-solid p-3 mb-3 bg-white shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-muted" style="font-size: 13px;">Subtotal:</span>
                            <span id="subtotalSpan" class="fw-bold text-dark" style="font-size: 13px;">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2" style="border-color: var(--gold-border) !important;">
                            <strong class="fs-6 text-dark">TOTAL:</strong>
                            <strong id="totalSpan" class="fs-5 text-dark">Rp 0</strong>
                        </div>
                    </div>

                    <!-- Pesan validasi stok (Issue #42): diisi dari /api/checkout -->
                    <div id="alertStok" class="alert alert-danger py-2 small d-none"></div>
                    <div id="alertSukses" class="alert alert-success py-2 small d-none"></div>

                    <div class="d-grid gap-2">
                        <button type="button" id="btnBayar" class="btn wf-btn-dark py-3 shadow-sm text-center fw-bold text-uppercase" style="border-radius: 12px; font-size: 14px; letter-spacing: 1px;">BAYAR &amp; CETAK</button>
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" id="btnBatal" class="btn w-100 wf-btn-light py-2 shadow-sm fw-bold text-dark" style="font-size: 13px; border-radius: 10px;">Batal</button>
                            </div>
                            <div class="col-6">
                                <button type="button" id="btnSimpanDraft" class="btn w-100 wf-btn-light py-2 shadow-sm fw-bold text-dark" style="font-size: 13px; border-radius: 10px;">
                                    <i class="bi bi-bookmark-fill me-1"></i>SIMPAN DRAFT
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Issue #43: label draf tertunda (opsional, biar gampang dicarikan) -->
                    <div class="wf-box-solid p-3 mt-3 bg-white shadow-sm">
                        <label for="inputNamaDraf" class="fw-bold text-muted d-block mb-1" style="font-size: 12px;">Nama draf (opsional)</label>
                        <input type="text" id="inputNamaDraf" class="form-control form-control-sm shadow-none" maxlength="100" placeholder="Mis. Pelanggan Anonim / sisa pembayaran" style="font-size: 13px;">
                        <small class="text-muted" style="font-size: 11px;">Menyimpan draf TIDAK memotong stok — stok baru berkurang saat draf dibayar.</small>
                    </div>
                </div>
            </div>

            <!-- Issue #43 — Draf Transaksi: transaksi tertunda yang sudah disimpan kasir -->
            <section class="mt-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold text-dark" style="font-size: 13px;">
                        <i class="bi bi-bookmarks-fill me-1"></i>Draf Transaksi Tertunda (<span id="jumlahDraf">0</span>)
                    </span>
                    <button type="button" id="btnMuatUlangDraf" class="btn btn-sm wf-btn-light py-0 px-2 shadow-sm" style="font-size: 12px;">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>
                <div id="alertDraf" class="alert py-2 small d-none"></div>
                <div id="daftarDraf"></div>
            </section>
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
                    <a href="{{ route('kasir.pembayaran') }}" class="nav-link-wf active">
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
                        <strong class="d-block fw-bold text-dark" style="font-size: 13px;">Petugas Kasir</strong>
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
        var TOKEN = localStorage.getItem('annur_token') || '';
        var API = {
            checkout: '/api/checkout',
            validasi: '/api/checkout/validasi',
            drafts: '/api/transaction-drafts',  // Issue #43 — Draf Transaksi
            transactions: '/api/transactions'   // Issue #44 — Simpan record transaksi
        };
        var URL_TRANSAKSI = document.body.dataset.transaksiUrl;
        var URL_LOGIN = document.body.dataset.loginUrl;

        function formatRp(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        function headers() {
            return {
                'Authorization': 'Bearer ' + TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            };
        }

        // Baca keranjang lalu SATUKAN baris dengan varian yang sama.
        // Halaman scan barcode menambah satu baris per scan, jadi scan 3x produk
        // yang sama akan tampil 3 baris kembar kalau tidak digabung di sini.
        function bacaKeranjang() {
            var mentah;
            try {
                mentah = JSON.parse(localStorage.getItem('annur_keranjang') || '[]');
            } catch (e) {
                return [];
            }

            var gabungan = {};
            var hasil = [];

            mentah.forEach(function (item) {
                var id = item.variant_id;

                // Baris tanpa variant_id: biarkan apa adanya, jangan sampai hilang.
                if (id === undefined || id === null || id === '') {
                    hasil.push(item);
                    return;
                }

                if (gabungan[id]) {
                    gabungan[id].qty = (gabungan[id].qty || 1) + (item.qty || 1);
                    return;
                }

                gabungan[id] = Object.assign({}, item, { qty: item.qty || 1 });
                hasil.push(gabungan[id]);
            });

            return hasil;
        }

        // Simpan hasil gabungan supaya localStorage tidak menumpuk baris kembar.
        function simpanKeranjang(keranjang) {
            localStorage.setItem('annur_keranjang', JSON.stringify(keranjang));
            location.reload();
        }

        // Bentuk body /api/checkout dari isi keranjang FE.
        function bodyCheckout() {
            return JSON.stringify({
                items: bacaKeranjang().map(function (item) {
                    return { varian_id: item.variant_id, jumlah: item.qty || 1 };
                }),
                metode_bayar: metodeBayar
            });
        }

        function tulisPesan(id, pesan) {
            var box = document.getElementById(id);
            if (!box) return;
            box.textContent = pesan;
            box.classList.remove('d-none');
        }

        function bersihkanPesan() {
            ['alertStok', 'alertSukses'].forEach(function (id) {
                var box = document.getElementById(id);
                if (box) { box.textContent = ''; box.classList.add('d-none'); }
            });
        }

        function renderKeranjang() {
            var keranjang = bacaKeranjang();
            var daftar = document.getElementById('daftarKeranjang');
            var jumlahEl = document.getElementById('jumlahKeranjang');
            var subtotalEl = document.getElementById('subtotalSpan');
            var totalEl = document.getElementById('totalSpan');

            if (!daftar) return;

            daftar.innerHTML = '';
            var totalItem = 0;
            var total = 0;

            if (keranjang.length === 0) {
                daftar.innerHTML = '<div class="wf-box-solid p-3 bg-white shadow-sm text-center text-muted small">'
                    + 'Keranjang masih kosong. Scan barcode atau pilih produk dulu.</div>';
            }

            keranjang.forEach(function (item, i) {
                totalItem += item.qty || 1;
                total += (item.price || 0) * (item.qty || 1);

                var el = document.createElement('div');
                el.className = 'wf-box-solid p-3 mb-3 d-flex align-items-center justify-content-between bg-white shadow-sm';
                el.setAttribute('data-varian', item.variant_id || '');
                el.innerHTML = '<div class="d-flex align-items-center gap-3">' +
                    '<div class="wf-box rounded-2 d-flex align-items-center justify-content-center text-muted bg-light border" style="width: 55px; height: 55px; font-size: 9px;">[ GAMBAR ]</div>' +
                    '<div>' +
                    '<span class="fw-bold d-block text-dark" style="font-size: 14px; line-height: 1.3;">' + (item.name || 'Produk') + '</span>' +
                    '<strong class="text-dark">' + formatRp(item.price) + '</strong>' +
                    '<small class="badge stokBadge d-none mt-1" style="font-size: 10px;"></small>' +
                    '</div>' +
                    '</div>' +
                    '<div class="d-flex align-items-center gap-2">' +
                    '<button class="btn btn-sm wf-btn-light py-0 px-2 shadow-sm" style="font-size: 12px;" data-idx="' + i + '" data-act="kurang">-</button>' +
                    '<span class="fw-bold px-1 text-dark" style="font-size: 14px;">' + (item.qty || 1) + '</span>' +
                    '<button class="btn btn-sm wf-btn-light py-0 px-2 shadow-sm" style="font-size: 12px;" data-idx="' + i + '" data-act="tambah">+</button>' +
                    '</div>';
                daftar.appendChild(el);
            });

            if (jumlahEl) jumlahEl.textContent = totalItem;
            if (subtotalEl) subtotalEl.textContent = formatRp(total);
            if (totalEl) totalEl.textContent = formatRp(total);

            // Issue #44: panel QRIS ikut menampilkan total.
            var qrisTotalEl = document.getElementById('qrisTotal');
            if (qrisTotalEl) qrisTotalEl.textContent = formatRp(total);

            daftar.onclick = function (e) {
                var btn = e.target.closest('button');
                if (!btn) return;
                var i = btn.getAttribute('data-idx');
                var act = btn.getAttribute('data-act');
                if (i === null || !act) return;
                var keranjang2 = bacaKeranjang();
                if (!keranjang2[i]) return;
                if (act === 'tambah') {
                    keranjang2[i].qty = (keranjang2[i].qty || 1) + 1;
                    simpanKeranjang(keranjang2);
                    return;
                }
                // Kurang: kalau qty masih >1 turunkan; kalau sudah 1 -> hapus item.
                if ((keranjang2[i].qty || 1) > 1) {
                    keranjang2[i].qty = (keranjang2[i].qty || 1) - 1;
                    simpanKeranjang(keranjang2);
                    return;
                }
                var target = keranjang2[i];
                var mentah;
                try {
                    mentah = JSON.parse(localStorage.getItem('annur_keranjang') || '[]');
                } catch (err) { mentah = []; }
                var sudahHapus = false;
                var bersih = mentah.filter(function (item) {
                    var tanpaId = item.variant_id === undefined || item.variant_id === null || item.variant_id === '';
                    if (target.variant_id !== undefined && target.variant_id !== null && target.variant_id !== '') {
                        // Buang SEMUA baris mentah varian ini (scan berkali-kali
                        // bisa menyisakan beberapa baris sebelum digabung).
                        return String(item.variant_id) !== String(target.variant_id);
                    }
                    // Baris tanpa variant_id: buang baris tanpa-id pertama saja.
                    if (!tanpaId) return true;
                    if (sudahHapus) return true;
                    sudahHapus = true;
                    return false;
                });
                simpanKeranjang(bersih);
            };
        }

        // Pilih metode bayar (Tunai / Transfer). Transfer membuka pilihan channel:
        // QRIS, DANA, OVO, GoPay, ShopeePay, BRI, BCA, Mandiri, BNI (Issue #44).
        var metodeBayar = 'tunai';
        var channelBayar = 'qris';

        // Label channel untuk struk (sama dengan Transaction::CHANNELS di BE).
        var CHANNEL_LABEL = {
            qris: 'QRIS', dana: 'DANA', ovo: 'OVO', gopay: 'GoPay', shopeepay: 'ShopeePay',
            bri: 'BRI', bca: 'BCA', mandiri: 'Mandiri', bni: 'BNI'
        };

        function labelBayar() {
            return metodeBayar === 'transfer'
                ? 'Transfer (' + (CHANNEL_LABEL[channelBayar] || channelBayar) + ')'
                : 'Tunai';
        }

        function sorotTombol(tombol, aktif) {
            tombol.forEach(function (b) {
                b.classList.remove('wf-btn-dark');
                b.classList.add('wf-btn-light');
            });
            aktif.classList.remove('wf-btn-light');
            aktif.classList.add('wf-btn-dark');
        }

        // Tampilkan gambar channel aktif. File dibaca dari public/aset/<channel>.png:
        //   qris.png, dana.png, ovo.png, gopay.png, shopeepay.png,
        //   bri.png, bca.png, mandiri.png, bni.png
        // Bila file belum ada, tampilkan petunjuk lokasi (bukan gambar kosong/error).
        function tampilChannel() {
            var panel = document.getElementById('panelChannel');
            var img = document.getElementById('imgChannel');
            var judul = document.getElementById('channelJudul');
            var hint = document.getElementById('channelTanpaGambar');
            if (!panel || !img) return;

            var aktif = metodeBayar === 'transfer';
            panel.classList.toggle('d-none', !aktif);
            if (!aktif) return;

            var label = CHANNEL_LABEL[channelBayar] || String(channelBayar).toUpperCase();
            img.alt = label + ' An-Nur';
            img.classList.remove('d-none');
            if (judul) judul.textContent = 'SCAN / BAYAR KE ' + label;
            if (hint) { hint.textContent = ''; hint.classList.add('d-none'); }

            img.onerror = function () {
                img.classList.add('d-none');
                if (hint) {
                    hint.innerHTML = 'Gambar ' + label + ' belum ada. Taruh filenya sebagai <code>public/aset/'
                        + channelBayar + '.png</code> lalu refresh halaman.';
                    hint.classList.remove('d-none');
                }
            };

            // ?v= supaya gambar tidak nyangkut di cache browser saat file diganti.
            img.src = '/aset/' + channelBayar + '.png?v=' + Date.now();
        }

        function aturChannel() {
            var tombol = Array.prototype.slice.call(document.querySelectorAll('#channelRow button'));
            if (tombol.length === 0) return;

            tombol.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    sorotTombol(tombol, btn);
                    channelBayar = btn.getAttribute('data-channel') || 'qris';
                    tampilChannel();
                });
            });
        }

        function aturMetodeBayar() {
            var tombol = Array.prototype.slice.call(document.querySelectorAll('#metodeBayarRow button'));

            tombol.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    sorotTombol(tombol, btn);
                    metodeBayar = btn.textContent.trim().toLowerCase();

                    var panel = document.getElementById('panelTransfer');
                    if (panel) {
                        panel.classList.toggle('d-none', metodeBayar !== 'transfer');
                    }

                    tampilChannel();
                });
            });

            aturChannel();
            tampilChannel();
        }

        // Issue #42 langkah 1: cek stok TANPA memotong, supaya kasir tahu lebih awal.
        function cekStok() {
            var keranjang = bacaKeranjang();
            if (!TOKEN || keranjang.length === 0) return Promise.resolve(null);

            return fetch(API.validasi, { method: 'POST', headers: headers(), body: bodyCheckout() })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, status: r.status, j: j }; }); })
                .then(function (res) {
                    if (!res.ok || !res.j.data) return null;
                    res.j.data.item.forEach(function (row) {
                        var kartu = document.querySelector('[data-varian="' + row.varian_id + '"] .stokBadge');
                        if (!kartu) return;
                        kartu.classList.remove('d-none', 'text-bg-success', 'text-bg-danger');
                        if (row.cukup) {
                            kartu.classList.add('text-bg-success');
                            kartu.textContent = 'Stok tersedia ' + row.stok_tersedia;
                        } else {
                            kartu.classList.add('text-bg-danger');
                            kartu.textContent = 'Kurang ' + row.stok_kurang + ' (stok ' + row.stok_tersedia + ')';
                        }
                    });
                    return res.j.data;
                })
                .catch(function () { return null; });
        }

        // Issue #42 langkah 2: bayar -> server menolak bila stok kurang, memotong stok bila cukup.
        function bayar() {
            var btn = document.getElementById('btnBayar');
            var keranjang = bacaKeranjang();
            bersihkanPesan();

            if (!TOKEN) {
                tulisPesan('alertStok', 'Sesi kasir habis. Silakan login ulang di halaman login.');
                setTimeout(function () { location.href = URL_LOGIN; }, 1800);
                return;
            }
            if (keranjang.length === 0) {
                tulisPesan('alertStok', 'Keranjang masih kosong — tidak ada yang bisa dibayar.');
                return;
            }

            btn.disabled = true;
            var teksAwal = btn.textContent;
            btn.textContent = 'MEMPROSES...';

            fetch(API.checkout, { method: 'POST', headers: headers(), body: bodyCheckout() })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, status: r.status, j: j }; }); })
                .then(function (res) {
                    if (res.status === 401) {
                        localStorage.removeItem('annur_token');
                        tulisPesan('alertStok', 'Sesi kasir habis. Silakan login ulang.');
                        setTimeout(function () { location.href = URL_LOGIN; }, 1800);
                        return;
                    }

                    if (!res.ok) {
                        // Stok kurang (422) atau data tidak valid: tampilkan pesan server, keranjang utuh.
                        var j = res.j || {};
                        var pesan = j.message || 'Transaksi ditolak server.';
                        if (j.errors && j.errors.stok) pesan = [].concat(j.errors.stok).join(' ');
                        tulisPesan('alertStok', pesan);
                        cekStok();
                        return;
                    }

                    var data = res.j.data;

                    // Issue #44: checkout sudah sukses (stok terpotong) -> simpan
                    // record transaksi. Tunai tanpa channel; Transfer kirim channel
                    // (qris/dana/ovo/gopay/shopeepay/bri/bca/mandiri/bni).
                    // Kalau gagal simpan, struk lokal tetap ada supaya kasir tidak rugi.
                    fetch(API.transactions, {
                        method: 'POST',
                        headers: headers(),
                        body: JSON.stringify({
                            items: data.item.map(function (i) {
                                return { varian_id: i.varian_id, jumlah: i.jumlah };
                            }),
                            metode_bayar: metodeBayar,
                            channel: metodeBayar === 'transfer' ? channelBayar : null,
                            tanggal: data.transaksi.tanggal
                        })
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (j) {
                            if (j && j.success && j.data && j.data.transaksi) {
                                data.transaksi.id_transaksi = j.data.transaksi.id;
                                data.transaksi.label_bayar = j.data.transaksi.label_bayar || labelBayar();
                                localStorage.setItem('annur_struk', JSON.stringify(data));
                            }
                        })
                        .catch(function () {});

                    // Simpan dulu TANPA id (fallback print lokal). Redirect ke
                    // halaman struk di-delay sampai POST /api/transactions di
                    // atas selesai (lihat setTimeout sukses) supaya
                    // id_transaksi sudah tersimpan sebelum halaman struk dibuka.
                    data.transaksi.label_bayar = labelBayar();
                    localStorage.setItem('annur_struk', JSON.stringify(data));
                    localStorage.removeItem('annur_keranjang');
                    tulisPesan('alertSukses', res.j.message + ' Total ' + formatRp(data.transaksi.total_harga) + '.');

                    // Issue #43: transaksi tertunda yang barusan dibayar tidak boleh
                    // tetap berstatus draf -> hapus lewat DELETE /api/transaction-drafts/{id}.
                    var draftDipakai = localStorage.getItem('annur_draft_dipakai');
                    if (draftDipakai) {
                        localStorage.removeItem('annur_draft_dipakai');
                        fetch(API.drafts + '/' + draftDipakai, { method: 'DELETE', headers: headers() })
                            .then(function () { muatDraf(); })
                            .catch(function () {});
                    }

                    setTimeout(function () { location.href = URL_TRANSAKSI; }, 900);
                })
                .catch(function () {
                    tulisPesan('alertStok', 'Gagal menghubungi server. Cek koneksi lalu ulangi.');
                })
                .finally(function () {
                    if (btn) { btn.disabled = false; btn.textContent = teksAwal; }
                });
        }

        /* ===== Issue #43 — Draf Transaksi (GET / POST / DELETE /api/transaction-drafts) ===== */

        function tulisPesanDraf(pesan, sukses) {
            var box = document.getElementById('alertDraf');
            if (!box) return;
            box.textContent = pesan;
            box.className = 'alert py-2 small ' + (sukses ? 'alert-success' : 'alert-danger');
        }

        function bersihkanPesanDraf() {
            var box = document.getElementById('alertDraf');
            if (box) { box.textContent = ''; box.classList.add('d-none'); }
        }

        // POST /api/transaction-drafts — simpan keranjang jadi transaksi tertunda.
        function simpanDraft() {
            var btn = document.getElementById('btnSimpanDraft');
            var keranjang = bacaKeranjang();
            bersihkanPesanDraf();

            if (!TOKEN) {
                tulisPesanDraf('Sesi kasir habis. Silakan login ulang di halaman login.');
                setTimeout(function () { location.href = URL_LOGIN; }, 1800);
                return;
            }
            if (keranjang.length === 0) {
                tulisPesanDraf('Keranjang masih kosong — tidak ada yang bisa disimpan sebagai draf.');
                return;
            }

            btn.disabled = true;
            var teksAwal = btn.textContent;
            btn.textContent = 'MENYIMPAN...';

            var body = JSON.stringify({
                name: (document.getElementById('inputNamaDraf') || {}).value || '',
                items: keranjang.map(function (item) {
                    return { varian_id: item.variant_id, jumlah: item.qty || 1 };
                }),
                metode_bayar: metodeBayar
            });

            fetch(API.drafts, { method: 'POST', headers: headers(), body: body })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, status: r.status, j: j }; }); })
                .then(function (res) {
                    if (res.status === 401) {
                        localStorage.removeItem('annur_token');
                        tulisPesanDraf('Sesi kasir habis. Silakan login ulang.');
                        setTimeout(function () { location.href = URL_LOGIN; }, 1800);
                        return;
                    }
                    if (!res.ok) {
                        var j = res.j || {};
                        var pesan = j.message || 'Draf gagal disimpan.';
                        if (j.errors) {
                            var pertama = Object.keys(j.errors).map(function (k) { return [].concat(j.errors[k])[0]; })[0];
                            if (pertama) pesan = pertama;
                        }
                        tulisPesanDraf(pesan);
                        return;
                    }

                    var d = res.j.data.draft;
                    tulisPesanDraf(res.j.message + ' Draf #' + d.id + ' — ' + d.name + ' (' + formatRp(d.total) + ').', true);
                    if (document.getElementById('inputNamaDraf')) document.getElementById('inputNamaDraf').value = '';
                    muatDraf();
                })
                .catch(function () {
                    tulisPesanDraf('Gagal menghubungi server. Cek koneksi lalu ulangi.');
                })
                .finally(function () {
                    if (btn) { btn.disabled = false; btn.textContent = teksAwal; }
                });
        }

        // GET /api/transaction-drafts — daftar draf tertunda milik kasir ini.
        function muatDraf() {
            var daftar = document.getElementById('daftarDraf');
            var jumlah = document.getElementById('jumlahDraf');
            if (!daftar) return;

            if (!TOKEN) {
                daftar.innerHTML = '';
                if (jumlah) jumlah.textContent = '0';
                return;
            }

            daftar.innerHTML = '<div class="wf-box-solid p-3 bg-white shadow-sm text-center text-muted small">Memuat draf...</div>';

            fetch(API.drafts + '?per_page=20', { headers: headers() })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, status: r.status, j: j }; }); })
                .then(function (res) {
                    if (!res.ok || !res.j.data) {
                        daftar.innerHTML = '<div class="wf-box-solid p-3 bg-white shadow-sm text-center text-muted small">'
                            + 'Daftar draf tidak bisa dimuat (' + res.status + ').</div>';
                        return;
                    }

                    var drafts = res.j.data.drafts || [];
                    cacheDraf = drafts;   // dipakai pakaiDraft() saat tombol MUAT ditekan
                    if (jumlah) jumlah.textContent = res.j.data.meta ? res.j.data.meta.total : drafts.length;

                    if (drafts.length === 0) {
                        daftar.innerHTML = '<div class="wf-box-solid p-3 bg-white shadow-sm text-center text-muted small">'
                            + 'Belum ada draf tersimpan.</div>';
                        return;
                    }

                    daftar.innerHTML = drafts.map(function (d) {
                        var baris = (d.items || []).map(function (i) {
                            return '<div class="d-flex justify-content-between" style="font-size: 12px;">'
                                + '<span class="text-muted">' + i.jumlah + 'x ' + (i.nama || 'Produk')
                                + (i.ukuran ? ' (' + i.ukuran + ')' : '') + '</span>'
                                + '<span class="text-muted">' + formatRp(i.subtotal) + '</span></div>';
                        }).join('');

                        return '<div class="wf-box-solid p-3 mb-3 bg-white shadow-sm" data-draf="' + d.id + '">'
                            + '<div class="d-flex justify-content-between align-items-start mb-2">'
                            + '<div>'
                            + '<span class="fw-bold d-block text-dark" style="font-size: 14px;">' + (d.name || 'Draf') + '</span>'
                            + '<small class="text-muted" style="font-size: 11px;">#' + d.id + ' · ' + (d.jumlah_unit || 0)
                            + ' unit · ' + (d.metode_label || 'Tunai') + ' · ' + (d.dibuat_pada || '')
                            + (d.kasir ? ' · ' + d.kasir : '') + '</small>'
                            + '</div>'
                            + '<strong class="text-dark" style="font-size: 14px;">' + formatRp(d.total) + '</strong>'
                            + '</div>'
                            + baris
                            + '<div class="d-flex gap-2 mt-3">'
                            + '<button type="button" class="btn btn-sm wf-btn-dark px-3" style="font-size: 12px;" data-act="muat">MUAT KE KERANJANG</button>'
                            + '<button type="button" class="btn btn-sm wf-btn-light px-3 text-dark" style="font-size: 12px;" data-act="hapus">HAPUS</button>'
                            + '</div></div>';
                    }).join('');
                })
                .catch(function () {
                    daftar.innerHTML = '<div class="wf-box-solid p-3 bg-white shadow-sm text-center text-muted small">'
                        + 'Gagal menghubungi server untuk daftar draf.</div>';
                });
        }

        // Muat draf ke localStorage keranjang (bentuknya sama dengan yang ditulis
        // halaman pindai barcode), lalu reload supaya renderKeranjang() membacanya.
        // Datanya diambil dari cache hasil GET — tiket #43 hanya punya GET daftar,
        // POST simpan, dan DELETE hapus (tidak ada endpoint detail).
        function pakaiDraft(id) {
            var draft = draftDariDaftar(id);

            if (!draft || !draft.items || draft.items.length === 0) {
                tulisPesanDraf('Draf #' + id + ' tidak bisa dimuat — muat ulang daftar draf lalu coba lagi.');
                return;
            }
            if (bacaKeranjang().length > 0 && !confirm('Keranjang sekarang akan diganti isi draf "' + (draft.name || id) + '". Lanjut?')) {
                return;
            }
            var keranjang = draft.items.map(function (i) {
                return {
                    variant_id: i.varian_id,
                    name: (i.nama || 'Produk') + (i.ukuran ? ' (' + i.ukuran + ')' : ''),
                    price: Number(i.harga || 0),
                    qty: i.jumlah || 1
                };
            });
            localStorage.setItem('annur_keranjang', JSON.stringify(keranjang));
            // Diingat: kalau draf ini nanti dibayar, drafnya sendiri ikut dihapus
            // oleh blok sukses di bayar() supaya tidak tertinggal sebagai "tertunda".
            localStorage.setItem('annur_draft_dipakai', String(draft.id));
            location.reload();
        }

        // Cache daftar draf hasil GET terakhir, untuk cadangan saat muat ke keranjang.
        var cacheDraf = [];
        function draftDariDaftar(id) {
            for (var i = 0; i < cacheDraf.length; i++) {
                if (String(cacheDraf[i].id) === String(id)) return cacheDraf[i];
            }
            return null;
        }

        function hapusDraft(id) {
            if (!confirm('Hapus draf #' + id + '? Transaksi tertunda ini hilang permanen.')) return;

            fetch(API.drafts + '/' + id, { method: 'DELETE', headers: headers() })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, status: r.status, j: j }; }); })
                .then(function (res) {
                    if (res.status === 401) {
                        tulisPesanDraf('Sesi kasir habis. Silakan login ulang.');
                        setTimeout(function () { location.href = URL_LOGIN; }, 1800);
                        return;
                    }
                    if (!res.ok) {
                        tulisPesanDraf((res.j && res.j.message) || 'Draf #' + id + ' gagal dihapus.');
                        return;
                    }
                    tulisPesanDraf(res.j.message + ' Draf #' + id + ' dihapus.', true);
                    muatDraf();
                })
                .catch(function () {
                    tulisPesanDraf('Gagal menghubungi server saat menghapus draf.');
                });
        }

        renderKeranjang();
        aturMetodeBayar();
        cekStok();
        muatDraf();

        var btnBayar = document.getElementById('btnBayar');
        if (btnBayar) btnBayar.addEventListener('click', bayar);

        var btnBatal = document.getElementById('btnBatal');
        if (btnBatal) btnBatal.addEventListener('click', batal);

        var btnDraft = document.getElementById('btnSimpanDraft');

        function batal() {
            if (!confirm('Batalkan transaksi ini? Keranjang akan dikosongkan.')) return;

            localStorage.removeItem('annur_keranjang');
            localStorage.removeItem('annur_draft_dipakai');

            // Reset metode bayar ke tunai
            metodeBayar = 'tunai';
            var tombolMetode = Array.prototype.slice.call(document.querySelectorAll('#metodeBayarRow button'));
            if (tombolMetode.length >= 2) {
                sorotTombol(tombolMetode, tombolMetode[0]); // Tunai = index 0
            }
            var panel = document.getElementById('panelTransfer');
            if (panel) panel.classList.add('d-none');
            tampilChannel();

            // Bersihkan pesan
            bersihkanPesan();
            bersihkanPesanDraf();

            // Re-render keranjang (kosong)
            renderKeranjang();

            // Hapus input nama draf
                    var inputDraf = document.getElementById('inputNamaDraf');
                    if (inputDraf) inputDraf.value = '';
        
                    // Redirect ke dashboard setelah batal
                    window.location.href = '{{ route("kasir.dashboard") }}';
        }
        if (btnDraft) btnDraft.addEventListener('click', simpanDraft);

        var btnRefresh = document.getElementById('btnMuatUlangDraf');
        if (btnRefresh) btnRefresh.addEventListener('click', muatDraf);

        var daftarDrafBox = document.getElementById('daftarDraf');
        if (daftarDrafBox) {
            daftarDrafBox.addEventListener('click', function (e) {
                var btn = e.target.closest('button');
                if (!btn) return;
                var kartu = btn.closest('[data-draf]');
                if (!kartu) return;
                var id = kartu.getAttribute('data-draf');
                var act = btn.getAttribute('data-act');
                if (act === 'muat') pakaiDraft(id);
                if (act === 'hapus') hapusDraft(id);
            });
        }
    })();
    </script>
</body>
</html>
