<!DOCTYPE html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutup Kasir Harian - Toko Sepatu AN-NUR</title>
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
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container" style="max-width: 800px;">
            <div class="mb-4">
                <h3 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Tutup Kasir Harian</h3>
                <small class="text-muted fw-bold">Rekapitulasi dan Settlement Kasir &bull; <span id="tanggalLabel">Tanggal: ...</span></small>
            </div>

            <div id="alertBox" class="alert alert-danger d-none" role="alert"></div>
            <div id="suksesBox" class="alert alert-success d-none" role="alert"></div>
            <form id="tutupForm" onsubmit="return false;">
                <!-- Ringkasan Sistem -->
                <div class="wf-box-solid p-4 mb-4 bg-white shadow-sm">
                    <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark" style="border-color: var(--gold-border) !important;">1. Rekapitulasi Menurut Sistem</h6>
                    <div class="mb-3" style="max-width: 320px;">
                        <label class="form-label fw-bold text-uppercase text-dark" style="font-size: 11px;">Tanggal</label>
                        <input type="date" id="tanggalInput" class="form-control wf-box-solid py-2 px-3 fw-bold bg-light shadow-none text-dark" style="font-size: 14px;">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 text-dark" style="font-size: 14px;">
                        <span class="text-muted fw-bold">Kas Awal / Modal Kasir</span>
                        <span class="fw-bold" id="modalAwalLabel">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 text-dark" style="font-size: 14px;">
                        <span class="text-muted fw-bold">Pendapatan Tunai (Cash)</span>
                        <span class="fw-bold" id="totalTunaiLabel">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 text-dark" style="font-size: 14px;">
                        <span class="text-muted fw-bold">Pendapatan Transfer / QRIS</span>
                        <span class="fw-bold" id="totalTransferLabel">Rp 0</span>
                    </div>
                    <hr class="my-3" style="border-color: var(--gold-border);">
                    <div class="d-flex justify-content-between align-items-center text-dark">
                        <strong class="fs-6">TOTAL KAS SEHARUSNYA:</strong>
                        <strong class="fs-5" id="totalSeharusnyaLabel">Rp 0</strong>
                    </div>
                </div>

                <!-- Input Fisik Kas -->
                <div class="wf-box-solid p-4 mb-4 bg-white shadow-sm">
                    <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark" style="border-color: var(--gold-border) !important;">2. Masukkan Perhitungan Fisik Kas Laci</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-uppercase text-dark" style="font-size: 11px;">Kas Awal / Modal Kasir (Rp)</label>
                        <input type="number" id="modalAwalInput" class="form-control wf-box-solid py-2 px-3 fw-bold bg-light shadow-none text-dark" value="500000" min="0" style="font-size: 14px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-uppercase text-dark" style="font-size: 11px;">Total Uang Tunai Fisik di Laci (Rp)</label>
                        <input type="number" id="uangFisikInput" class="form-control wf-box-solid py-2 px-3 fw-bold bg-light shadow-none text-dark" value="0" min="0" style="font-size: 14px;" required>
                        <small class="text-muted mt-1 d-block">Hitung seluruh fisik uang kertas dan koin di laci kasir.</small>
                    </div>

                    <div class="p-3 mb-3 wf-box-solid bg-light d-flex justify-content-between align-items-center border">
                        <div>
                            <span class="fw-bold d-block text-uppercase text-dark" style="font-size: 11px;">Selisih Kas (Fisik vs Sistem): <span id="labelSelisih"></span></span>
                            <small class="text-muted" style="font-size: 11px;">Positif = Surplus, Negatif = Kurang</small>
                        </div>
                        <span class="fw-bold fs-5 text-dark" id="selisihLabel">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-uppercase text-dark" style="font-size: 11px;">
                            Keterangan / Alasan Selisih <span class="text-danger">*Wajib jika ada selisih</span>
                        </label>
                        <textarea id="keteranganInput" class="form-control wf-box-solid p-3 shadow-none bg-white text-dark" rows="3" placeholder="Tuliskan alasan jika terdapat selisih uang kas..."></textarea>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-4">
                    <button type="button" id="btnSimpan" class="btn wf-btn-dark py-3 fw-bold text-uppercase shadow-sm" style="font-size: 14px; letter-spacing: 0.5px;">
                        <i class="bi bi-lock-fill me-2"></i> Konfirmasi Tutup Kasir & Cetak Laporan
                    </button>
                    <a href="{{ route('kasir.dashboard') }}" class="btn wf-btn-light py-2 text-decoration-none text-center fw-bold text-dark shadow-sm" style="font-size: 13px; border-radius: 10px;">
                        Kembali ke Dashboard
                    </a>
                </div>
            <div id="hasilClosingBox" class="wf-box-solid p-4 mb-4 bg-white shadow-sm d-none">
                    <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark" style="border-color: var(--gold-border) !important;">Hasil Tutup Kasir</h6>
                    <div id="hasilClosingContent" class="text-dark" style="font-size: 14px;"></div>
                </div>
            </form>
        </main>
    </div>

    <!-- SIDEBAR -->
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
                <a href="{{ route('kasir.produk') }}" class="nav-link-wf">
                    <i class="bi bi-box-seam fs-5"></i>
                    <span>Produk</span>
                </a>
                <a href="{{ route('kasir.tutup_kasir') }}" class="nav-link-wf active">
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
    var token = localStorage.getItem('annur_token') || '';
    var tanggalInput = document.getElementById('tanggalInput');
    var modalAwalInput = document.getElementById('modalAwalInput');
    var uangFisikInput = document.getElementById('uangFisikInput');
    var keteranganInput = document.getElementById('keteranganInput');
    var btnSimpan = document.getElementById('btnSimpan');
    var modalAwalLabel = document.getElementById('modalAwalLabel');
    var totalTunaiLabel = document.getElementById('totalTunaiLabel');
    var totalTransferLabel = document.getElementById('totalTransferLabel');
    var totalSeharusnyaLabel = document.getElementById('totalSeharusnyaLabel');
    var selisihLabel = document.getElementById('selisihLabel');
    var labelSelisih = document.getElementById('labelSelisih');
    var tanggalLabel = document.getElementById('tanggalLabel');
    var alertBox = document.getElementById('alertBox');
    var suksesBox = document.getElementById('suksesBox');
    var hasilBox = document.getElementById('hasilClosingBox');
    var hasilContent = document.getElementById('hasilClosingContent');
    var totalTunaiSistem = 0;
    var totalTransferSistem = 0;

    function formatRp(n) {
        n = Number(n || 0);
        return 'Rp ' + (n < 0 ? '-' : '') + Math.abs(n).toLocaleString('id-ID');
    }
    function formatTanggal(t) {
        if (!t) return '-';
        var d = new Date(t + 'T00:00:00');
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    }
    function hdrs() {
        return { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json', 'Content-Type': 'application/json' };
    }
    function tampilError(pesan) {
        alertBox.textContent = pesan;
        alertBox.classList.remove('d-none');
        suksesBox.classList.add('d-none');
    }
    function tampilSukses(pesan) {
        suksesBox.textContent = pesan;
        suksesBox.classList.remove('d-none');
        alertBox.classList.add('d-none');
    }
    function updateSelisihLive() {
        var modalAwal = Number(modalAwalInput.value || 0);
        var uangFisik = Number(uangFisikInput.value || 0);
        var totalSeharusnya = modalAwal + totalTunaiSistem;
        var selisih = uangFisik - totalSeharusnya;
        modalAwalLabel.textContent = formatRp(modalAwal);
        totalTunaiLabel.textContent = formatRp(totalTunaiSistem);
        totalTransferLabel.textContent = formatRp(totalTransferSistem);
        totalSeharusnyaLabel.textContent = formatRp(totalSeharusnya);
        tanggalLabel.textContent = 'Tanggal: ' + formatTanggal(tanggalInput.value);
        selisihLabel.textContent = (selisih > 0 ? '+' : '') + formatRp(selisih);
        labelSelisih.textContent = selisih > 0 ? '(Surplus)' : (selisih < 0 ? '(Kurang)' : '(Pas)');
        selisihLabel.classList.remove('text-dark', 'text-danger', 'text-success');
        selisihLabel.classList.add(selisih < 0 ? 'text-danger' : (selisih > 0 ? 'text-success' : 'text-dark'));
    }
    function tampilkanHasil(c) {
        hasilBox.classList.remove('d-none');
        hasilContent.innerHTML =
            '<div class="d-flex justify-content-between mb-2"><span class="text-muted fw-bold">Tanggal</span><span class="fw-bold">' + formatTanggal(c.tanggal) + '</span></div>' +
            '<div class="d-flex justify-content-between mb-2"><span class="text-muted fw-bold">Kasir</span><span class="fw-bold">' + (c.kasir || '-') + '</span></div>' +
            '<div class="d-flex justify-content-between mb-2"><span class="text-muted fw-bold">Modal Awal</span><span class="fw-bold">' + formatRp(c.modal_awal) + '</span></div>' +
            '<div class="d-flex justify-content-between mb-2"><span class="text-muted fw-bold">Pendapatan Tunai (Sistem)</span><span class="fw-bold">' + formatRp(c.total_tunai) + '</span></div>' +
            '<div class="d-flex justify-content-between mb-2"><span class="text-muted fw-bold">Pendapatan Transfer</span><span class="fw-bold">' + formatRp(c.total_transfer) + '</span></div>' +
            '<div class="d-flex justify-content-between mb-2"><span class="text-muted fw-bold">Total Seharusnya</span><span class="fw-bold">' + formatRp(c.total_seharusnya) + '</span></div>' +
            '<div class="d-flex justify-content-between mb-2"><span class="text-muted fw-bold">Uang Fisik</span><span class="fw-bold">' + formatRp(c.uang_fisik) + '</span></div>' +
            '<div class="d-flex justify-content-between mb-2"><span class="text-muted fw-bold">Selisih (' + (c.selisih_label || '') + ')</span><span class="fw-bold ' + (c.selisih < 0 ? 'text-danger' : (c.selisih > 0 ? 'text-success' : '')) + '">' + (c.selisih > 0 ? '+' : '') + formatRp(c.selisih) + '</span></div>' +
            (c.keterangan ? '<div class="mt-2 text-muted"><strong>Keterangan:</strong> ' + c.keterangan + '</div>' : '');
    }
    function muatRekap() {
        if (!token) { tampilError('Token login tidak ditemukan. Silakan login ulang.'); return; }
        var tanggal = tanggalInput.value || new Date().toISOString().slice(0, 10);
        tanggalInput.value = tanggal;
        fetch('/api/cash-closing?date=' + encodeURIComponent(tanggal), { headers: hdrs() })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
            .then(function (res) {
                if (!res.ok) throw new Error(res.body.message || 'Gagal memuat rekap.');
                var d = res.body.data || {};
                var sistem = d.sistem || {};
                totalTunaiSistem = sistem.total_tunai || 0;
                totalTransferSistem = sistem.total_transfer || 0;
                if (d.closing) {
                    modalAwalInput.value = d.closing.modal_awal || 500000;
                    uangFisikInput.value = d.closing.uang_fisik || 0;
                    keteranganInput.value = d.closing.keterangan || '';
                    tampilkanHasil(d.closing);
                }
                updateSelisihLive();
            })
            .catch(function (e) { tampilError(e.message); });
    }
    function simpanClosing() {
        if (!token) { tampilError('Token login tidak ditemukan. Silakan login ulang.'); return; }
        var payload = {
            tanggal: tanggalInput.value,
            modal_awal: Number(modalAwalInput.value || 0),
            uang_fisik: Number(uangFisikInput.value || 0),
            keterangan: keteranganInput.value || null
        };
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
        fetch('/api/cash-closing', { method: 'POST', headers: hdrs(), body: JSON.stringify(payload) })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
            .then(function (res) {
                if (!res.ok) {
                    var pesan = (res.body && res.body.message) ? res.body.message : 'Gagal menyimpan tutup kasir.';
                    if (res.body && res.body.errors && res.body.errors.keterangan) pesan += ' ' + res.body.errors.keterangan[0];
                    tampilError(pesan);
                    return;
                }
                tampilSukses(res.body.message);
                tampilkanHasil(res.body.data.closing);
                updateSelisihLive();
                window.print();
            })
            .catch(function (e) { tampilError('Gagal menyimpan: ' + e.message); })
            .finally(function () {
                btnSimpan.disabled = false;
                btnSimpan.innerHTML = '<i class="bi bi-lock-fill me-2"></i> Konfirmasi Tutup Kasir & Cetak Laporan';
            });
    }
    tanggalInput.value = new Date().toISOString().slice(0, 10);
    modalAwalInput.value = 500000;
    tanggalInput.addEventListener('change', muatRekap);
    modalAwalInput.addEventListener('input', updateSelisihLive);
    uangFisikInput.addEventListener('input', updateSelisihLive);
    btnSimpan.addEventListener('click', simpanClosing);
    muatRekap();
})();
</script>
</body>
</html>