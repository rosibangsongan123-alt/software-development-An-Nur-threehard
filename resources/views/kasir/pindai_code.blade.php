<?php
// Halaman Pindai Barcode - Toko Sepatu An-Nur
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pindai Barcode Langsung - Toko Sepatu AN-NUR</title>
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
    <!-- Scanner kamera nyata (opsional, via CDN; fallback input manual) -->
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</head>
<body class="min-vh-100 m-0" data-login-url="{{ route('login') }}" data-pembayaran-url="{{ route('kasir.pembayaran') }}">
    <!-- Pembungkus utama dibuat transparan penuh agar background body terlihat -->
    <div class="w-100 min-vh-100 d-flex flex-column bg-transparent">
        
        <!-- HEADER -->
        <header class="d-flex justify-content-between align-items-center px-4 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px); border-color: var(--gold-border) !important;">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('kasir.dashboard') }}" class="wf-btn-light p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-sm" style="width: 40px; height: 40px;">
                    <i class="bi bi-arrow-left fs-4 text-dark"></i>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 42px; height: 42px;">
                        <img src="{{ asset('aset/logo.png') }}" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                    </div>
                    <div class="lh-xs">
                        <span class="text-uppercase fw-semibold text-muted d-block" style="font-size: 10px; letter-spacing: 1px;">Toko Sepatu</span>
                        <strong class="fw-bold text-dark" style="font-size: 18px; letter-spacing: -0.5px;">AN-NUR</strong>
                    </div>
                </div>
            </div>
            <div class="text-muted fw-bold" style="font-size: 12px;">
                Scanner Mode
            </div>
        </header>

        <!-- KONTEN UTAMA KAMERA PEMINDAI -->
        <main class="flex-grow-1 bg-black d-flex flex-column align-items-center justify-content-between text-white p-4 position-relative">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-secondary opacity-25" style="z-index: 1;"></div>

            <div class="text-center position-relative" style="z-index: 2; margin-top: 20px;">
                <span id="statusKamera" class="badge bg-light text-dark fw-bold px-3 py-2 mb-2 shadow-sm" style="font-size: 12px;">
                    <i class="bi bi-camera-fill text-danger me-1"></i> Kamera Nonaktif
                </span>
                <p class="text-white fw-bold mb-0" style="font-size: 15px;">Arahkan kamera ke Barcode / QR Produk</p>
                <small class="text-white-50" style="font-size: 12px;">Posisikan kode di dalam area kotak pemindai</small>
            </div>

            <div class="position-relative d-flex align-items-center justify-content-center my-auto" style="z-index: 2;">
                <div class="scanner-viewfinder">
                    <!-- wadah video kamera html5-qrcode -->
                    <div id="containerScan" class="d-none"></div>
                    <!-- KOTAK FOKUS: sudut emas, luar area diredupkan -->
                    <div class="scan-frame">
                        <i class="sc sc-tl"></i><i class="sc sc-tr"></i>
                        <i class="sc sc-bl"></i><i class="sc sc-br"></i>
                    </div>
                    <div id="laser" class="scanner-laser d-none"></div>
                    <!-- tampilan saat kamera masih mati -->
                    <div id="viewMock" class="scanner-idle">
                        <i class="bi bi-upc-scan display-1"></i>
                        <span class="fw-bold" style="font-size: 13px;">Kamera belum aktif</span>
                        <small style="font-size: 12px;">Tekan "Mulai Kamera Pindai"</small>
                    </div>
                </div>
            </div>

            <!-- BAGIAN TOMBOL BAWAH -->
            <div class="w-100 text-center position-relative pb-3" style="max-width: 400px; z-index: 2;">
                <!-- Input kode manual -->
                <div class="mb-2">
                    <input type="text" id="kodeBarcode" class="form-control form-control-lg text-center" placeholder="Ketik atau tempel kode barcode" maxlength="64">
                </div>
                <!-- Tombol Cari Produk (panggil API barcode) -->
                <div class="mb-2">
                    <button id="btnCari" class="btn btn-light w-100 py-2.5 fw-bold text-dark shadow-sm rounded-pill">
                        <i class="bi bi-search me-2"></i> Cari Produk
                    </button>
                </div>
                <!-- Kamera nyala/mati -->
                <div class="d-grid gap-2 mb-3">
                    <button id="btnKamera" class="btn btn-outline-light w-100 py-2 fw-bold text-white rounded-pill">
                        <i class="bi bi-camera-fill me-2"></i> Mulai Kamera Pindai
                    </button>
                    <button id="btnStopKamera" class="btn btn-outline-light w-100 py-2 fw-bold text-white rounded-pill d-none">
                        <i class="bi bi-stop-fill me-2"></i> Stop Kamera
                    </button>
                </div>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('kasir.dashboard') }}" class="text-white text-decoration-none fw-bold small">
                        <i class="bi bi-x-circle me-1"></i> Batalkan & Kembali
                    </a>
                </div>
            </div>

            <!-- HASIL PEMINDAAN -->
            <div id="hasilScan" class="d-none w-100 text-center pb-4" style="max-width: 400px; z-index: 2;">
                <div class="card bg-white text-dark shadow-lg p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge bg-success text-white small">Ditemukan</span>
                        <button id="btnTutupHasil" class="btn-close btn-sm"></button>
                    </div>
                    <h6 id="hasilNama" class="fw-bold mb-1" style="font-size: 15px;"></h6>
                    <p id="hasilVarian" class="text-muted small mb-2"></p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <strong id="hasilHarga" class="fs-5 text-dark"></strong>
                        <span id="hasilStok" class="badge bg-light text-dark px-2 py-1 small"></span>
                    </div>
                    <button id="btnMasukkan" class="btn wf-btn-dark w-100 py-2 fw-bold text-white shadow-sm rounded-pill">
                        <i class="bi bi-cart-plus me-2"></i> Masukkan ke Keranjang
                    </button>
                </div>
                <div id="alertScan" class="alert alert-danger mt-3 d-none"></div>
            </div>
        </main>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    const URL_LOGIN = document.body.dataset.loginUrl;
    const URL_PEMBAYARAN = document.body.dataset.pembayaranUrl;
    const TOKEN = localStorage.getItem('annur_token') || '';
    const hasilBox = document.getElementById('hasilScan');
    const alertBox = document.getElementById('alertScan');

    function sembunyikanHasil() {
        hasilBox.classList.add('d-none');
        alertBox.classList.add('d-none');
    }

    function tampilkanError(pesan) {
        alertBox.textContent = pesan;
        alertBox.classList.remove('d-none');
    }

    // Panggil GET /api/products/barcode/{code} (Issue #41)
    async function cariProduk(kode) {
        if (!kode || !kode.trim()) {
            tampilkanError('Kode barcode masih kosong.');
            return;
        }
        const btn = document.getElementById('btnCari');
        btn.disabled = true;
        btn.textContent = 'Mencari...';
        sembunyikanHasil();

        try {
            const respons = await fetch('/api/products/barcode/' + encodeURIComponent(kode.trim()), {
                headers: {
                    'Authorization': 'Bearer ' + TOKEN,
                    'Accept': 'application/json',
                },
            });
            if (respons.status === 401) {
                localStorage.removeItem('annur_token');
                window.location.href = URL_LOGIN;
                return;
            }
            const hasil = await respons.json();
            if (!respons.ok || hasil.success !== true) {
                throw new Error(hasil.message || 'Produk tidak ditemukan.');
            }

            const data = hasil.data;
            const v = data.variant;
            document.getElementById('hasilNama').textContent = data.product.name;
            document.getElementById('hasilVarian').textContent = v.sku + '  ·  ' + (v.size || '-') + ' / ' + (v.color || '-') + (v.branch ? '  ·  ' + v.branch.name : '');
            document.getElementById('hasilHarga').textContent = 'Rp ' + Number(v.price || 0).toLocaleString('id-ID');
            document.getElementById('hasilStok').textContent = 'Stok tersedia: ' + (v.stock ?? 0);

            const tombol = document.getElementById('btnMasukkan');
            tombol.onclick = function () {
                const keranjang = JSON.parse(localStorage.getItem('annur_keranjang') || '[]');

                // Produk yang sama discan 2x/3x -> tambah jumlah, bukan baris baru,
                // supaya halaman pembayaran tidak menampilkan item kembar.
                const sudah = keranjang.find(function (item) { return item.variant_id === v.id; });

                if (sudah) {
                    sudah.qty = (sudah.qty || 1) + 1;
                } else {
                    keranjang.push({
                        product_id: data.product.id,
                        variant_id: v.id,
                        sku: v.sku,
                        name: data.product.name + ' (' + (v.size || '-') + ' / ' + (v.color || '-') + ')',
                        price: Number(v.price || 0),
                        qty: 1,
                    });
                }

                localStorage.setItem('annur_keranjang', JSON.stringify(keranjang));
                window.location.href = URL_PEMBAYARAN;
            };
            hasilBox.classList.remove('d-none');
        } catch (error) {
            tampilkanError(error.message);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Cari Produk';
        }
    }

    document.getElementById('btnCari').addEventListener('click', function () {
        cariProduk(document.getElementById('kodeBarcode').value);
    });
    document.getElementById('kodeBarcode').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') cariProduk(this.value);
    });
    document.getElementById('btnTutupHasil').addEventListener('click', sembunyikanHasil);

    // --- Kamera nyata (html5-qrcode) ---
    let scanner = null;
    const btnKamera = document.getElementById('btnKamera');
    const btnStop = document.getElementById('btnStopKamera');
    const viewMock = document.getElementById('viewMock');
    const containerScan = document.getElementById('containerScan');
    const laser = document.getElementById('laser');
    const statusKamera = document.getElementById('statusKamera');

    // Semua elemen UI kamera diubah serentak di sini supaya wadah video
    // sudah TERLIHAT dan berukuran saat scanner.start() dipanggil.
    function setKameraAktif(aktif) {
        btnKamera.classList.toggle('d-none', aktif);
        btnStop.classList.toggle('d-none', !aktif);
        viewMock.classList.toggle('d-none', aktif);
        containerScan.classList.toggle('d-none', !aktif);
        laser.classList.toggle('d-none', !aktif);
        statusKamera.innerHTML = aktif
            ? '<i class="bi bi-camera-fill text-success me-1"></i> Kamera Aktif'
            : '<i class="bi bi-camera-fill text-danger me-1"></i> Kamera Nonaktif';
    }

    function pesanKamera(error) {
        const kode = (error && (error.name || error.message)) || 'tidak diketahui';
        if (typeof Html5Qrcode === 'undefined') {
            return 'Pustaka scanner gagal dimuat. Butuh koneksi internet untuk CDN, atau gunakan input kode manual.';
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            return 'Kamera hanya bisa nyala di http://localhost atau HTTPS. Jangan buka lewat IP/address lain. Pakai input kode manual.';
        }
        if (/NotAllowedError|SecurityError|PermissionDenied/i.test(kode)) {
            return 'Izin kamera ditolak browser/Windows. Cek ikon kamera di address bar lalu izinkan, atau matikan blokir di Settings > Privacy > Camera.';
        }
        if (/NotFoundError/i.test(kode)) {
            return 'Webcam tidak terdeteksi browser. Coba restart browser atau colok ulang kamera, atau pakai input kode manual.';
        }
        if (/NotReadableError|TrackStartError|AbortError/i.test(kode)) {
            return 'Kamera sedang dipakai aplikasi lain (Zoom, Meet, Teams, aplikasi Camera). Tutup aplikasi itu lalu coba lagi.';
        }
        return 'Kamera tidak dapat dibuka (' + kode + '). Pakai input kode manual di atas.';
    }

    async function mulaiKamera(constraints) {
        scanner = new Html5Qrcode('containerScan');
        await scanner.start(
            constraints,
            { fps: 10, qrbox: { width: 240, height: 240 } },
            function (teks) {
                hentikanKamera();
                cariProduk(teks);
            },
            function () {}
        );
    }

    function hentikanKamera() {
        if (scanner) {
            try { scanner.stop().then(function () { scanner.clear(); }).catch(function () {}); } catch (e) {}
            scanner = null;
        }
        setKameraAktif(false);
    }

    btnKamera.addEventListener('click', async function () {
        alertBox.classList.add('d-none');

        if (typeof Html5Qrcode === 'undefined') {
            tampilkanError(pesanKamera(null));
            return;
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            tampilkanError(pesanKamera(null));
            return;
        }

        // wadah video harus visible + berukuran dulu, baru start()
        setKameraAktif(true);
        btnKamera.disabled = true;
        btnKamera.textContent = 'Menyalakan kamera...';

        try {
            await mulaiKamera({ facingMode: 'environment' });
        } catch (e) {
            // laptop sering cuma punya satu webcam: coba facingMode lain
            try {
                await mulaiKamera({ facingMode: 'user' });
            } catch (e2) {
                hentikanKamera();
                tampilkanError(pesanKamera(e2));
            }
        } finally {
            btnKamera.disabled = false;
            btnKamera.innerHTML = '<i class="bi bi-camera-fill me-2"></i> Mulai Kamera Pindai';
        }
    });

    btnStop.addEventListener('click', hentikanKamera);
    </script>
</body>
</html>