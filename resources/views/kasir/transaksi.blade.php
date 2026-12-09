<?php
// Halaman Transaksi Berhasil - Toko Sepatu An-Nur
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Berhasil - Toko Sepatu AN-NUR</title>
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
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container" style="max-width: 700px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="fw-bold mb-1" style="font-size: 24px; color: var(--text-dark);">Pembayaran</h3>
                    <small class="text-muted fw-bold"><i class="bi bi-geo-alt me-1"></i> Cabang: Kediri</small>
                </div>
                <span class="fw-bold text-muted" style="font-size: 13px;">(Kasir)</span>
            </div>

            <!-- Struk / Nota Transaksi Berhasil -->
            <div class="wf-box-solid p-4 text-center mb-4 bg-white shadow-sm">
                <div class="mb-3">
                    <div class="wf-btn-dark rounded-circle mx-auto d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px;">
                        <i class="bi bi-check-lg fs-4 text-white"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1 text-dark">Pembayaran Berhasil!</h4>
                <small class="text-muted fw-bold d-block mb-3" style="font-size: 12px;" id="invStruk">INV/20261022/0124</small>

                <hr class="my-3" style="border-color: var(--gold-border);">

                <div class="text-start px-2 mb-3">
                    <span class="fw-bold d-block mb-2 text-dark" style="font-size: 13px;">Daftar Barang:</span>
                    <div id="daftarStruk"></div>
                </div>

                <hr class="my-3" style="border-color: var(--gold-border);">

                <div class="text-start px-2">
                    <div class="d-flex justify-content-between align-items-center mb-2 text-dark">
                        <span class="fw-bold" style="font-size: 14px;">TOTAL</span>
                        <strong class="fw-bold fs-5" id="totalStruk">Rp 0</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 text-dark">
                        <span class="text-muted fw-bold" style="font-size: 13px;">Metode Bayar</span>
                        <span class="fw-bold" style="font-size: 13px;" id="metodeStruk">tunai</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 text-dark">
                        <span class="text-muted fw-bold" style="font-size: 13px;">Stok sesudah potong</span>
                        <span class="fw-bold" style="font-size: 13px;" id="sisaStruk">-</span>
                    </div>
                </div>

                <hr class="my-3" style="border-color: var(--gold-border);">
                <small class="text-muted fw-bold" id="kasirStruk" style="font-size: 11px;">(Kasir)</small>
            </div>

            <div class="d-grid gap-2 mb-5">
                <button type="button" id="btnCetak" class="btn wf-btn-dark py-3 d-flex align-items-center justify-content-center gap-2 shadow-sm fw-bold text-uppercase" style="font-size: 14px; letter-spacing: 0.5px;">
                    <i class="bi bi-printer fs-5"></i> CETAK STRUK
                </button>
                <button class="btn wf-btn-light py-2 shadow-sm fw-bold text-dark" style="font-size: 13px; border-radius: 10px;">
                    <i class="bi bi-whatsapp text-success me-1"></i> KIRIM STRUK (WhatsApp)
                </button>
                <a href="{{ route('kasir.pembayaran') }}" class="btn wf-btn-light py-2 shadow-sm text-dark text-decoration-none text-center fw-bold" style="font-size: 13px; border-radius: 10px; background-color: #f8f9fa !important;">
                    TRANSAKSI BARU
                </a>
            </div>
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
    // Isi struk dari hasil POST /api/checkout (Issue #42).
    // Data disimpan halaman Pembayaran tepat setelah stok dipotong.
    (function () {
        function formatRp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }

        var struk;
        try {
            struk = JSON.parse(localStorage.getItem('annur_struk') || 'null');
        } catch (e) { struk = null; }
        if (!struk || !struk.transaksi) return; // buka halaman ini langsung: biarkan default

        var t = struk.transaksi;
        var daftar = document.getElementById('daftarStruk');
        if (daftar) {
            daftar.innerHTML = (struk.item || []).map(function (i) {
                return '<div class="d-flex justify-content-between align-items-center mb-1 text-dark" style="font-size: 13px;">'
                    + '<span>' + i.jumlah + 'x ' + (i.nama || 'Produk') + (i.ukuran ? ' (' + i.ukuran + ')' : '') + '</span>'
                    + '<span class="fw-bold">' + formatRp(i.subtotal) + '</span></div>';
            }).join('');
        }

        var total = document.getElementById('totalStruk');
        if (total) total.textContent = formatRp(t.total_harga);

        var metode = document.getElementById('metodeStruk');
        if (metode) metode.textContent = t.label_bayar || t.metode_bayar || 'tunai';

        var sisa = document.getElementById('sisaStruk');
        if (sisa) {
            sisa.textContent = (struk.item || []).map(function (i) {
                return i.sku + ': ' + i.stok_sesudah;
            }).join(', ') || '-';
        }

        var kasir = document.getElementById('kasirStruk');
        if (kasir && t.kasir) kasir.textContent = '(' + t.kasir + ')';

        var inv = document.getElementById('invStruk');
        if (inv) {
            var d = new Date();
            var kode = '' + d.getFullYear() + ('0' + (d.getMonth() + 1)).slice(-2) + ('0' + d.getDate()).slice(-2);
            inv.textContent = 'INV/' + kode + '/' + (t.total_unit || 0) + 'UNIT';
        }
    })();

    // CETAK STRUK (Issue #33): prioritaskan PDF dari API
    // GET /api/transactions/{id}/receipt?format=pdf; kalau gagal (mis. token
    // habis / id belum tersimpan) fallback ke jendela print dari data lokal.
    document.getElementById('btnCetak').addEventListener('click', function () {
        var struk;
        try { struk = JSON.parse(localStorage.getItem('annur_struk') || 'null'); } catch (e) { struk = null; }
        if (!struk || !struk.transaksi) return;

        var t = struk.transaksi;
        // id_transaksi ditulis async oleh POST /api/transactions di halaman kasir.
        // Beri jeda 250ms supaya selesai sebelum diambil dari localStorage.
        setTimeout(function () {
            // Baca ulang dari localStorage (mungkin sudah diperbarui POST transaksi).
            var struk2;
            try { struk2 = JSON.parse(localStorage.getItem('annur_struk') || 'null'); } catch (e) { struk2 = null; }
            var t2 = (struk2 && struk2.transaksi) ? struk2.transaksi : t;
            var idTrx = t2.id_transaksi || t2.id;
            var token = localStorage.getItem('annur_token') || '';

            function formatRp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }

            function bukaPrintLokal() {
                var items = (struk.item || []).map(function (i) {
                    return '<tr><td>' + i.jumlah + ' x ' + (i.nama || 'Produk') + (i.ukuran ? ' (' + i.ukuran + ')' : '') + '</td><td class="text-end fw-bold">' + formatRp(i.subtotal) + '</td></tr>';
                }).join('');

                var receiptHtml = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Cetak Struk - ' + (t.tanggal || '') + '</title><style>body { font-family: "Plus Jakarta Sans", sans-serif; margin: 20px; } .receipt { max-width: 800px; margin: 0 auto; } .header { text-align: center; margin-bottom: 20px; } .section { margin-bottom: 20px; } @media print { body { margin: 0; } }</style></head><body><div class="receipt"><div class="header"><h2>Toko Sepatu AN-NUR</h2><p>CETAK STRUK</p><hr></div><div class="section"><p><strong>Tanggal:</strong> ' + (t.tanggal || '-') + '</p><p><strong>Kasir:</strong> ' + (t.kasir || 'Tidak diketahui') + '</p><p><strong>Metode Bayar:</strong> ' + (t.label_bayar || t.metode_bayar || 'tunai') + '</p>' + ((t.metode_bayar === 'transfer' && t.channel) ? '<p><strong>Channel:</strong> ' + (t.channel_label || t.channel) + '</p>' : '') + '</div><div class="section"><h4>Daftar Barang:</h4><table class="table table-sm">' + items + '</table></div><div class="section total"><p><strong>TOTAL:</strong> ' + formatRp(t.total_harga) + '</p></div></div></body></html>';

                var printWindow = window.open('', '_blank');
                if (!printWindow) return;
                printWindow.document.write(receiptHtml);
                printWindow.document.close();
                printWindow.focus();
                printWindow.print();
            }

            if (!idTrx || !token) { bukaPrintLokal(); return; }

            fetch('/api/transactions/' + encodeURIComponent(idTrx) + '/receipt?format=pdf', {
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/pdf' }
            })
                .then(function (r) {
                    if (!r.ok) throw new Error('HTTP ' + r.status);
                    return r.blob();
                })
                .then(function (blob) {
                    var url = URL.createObjectURL(blob);
                    // Force download PDF (bukan buka tab baru).
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'struk-' + idTrx + '.pdf';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(function () { URL.revokeObjectURL(url); }, 500);
                })
                .catch(function (err) { console.warn('PDF API gagal:', err); bukaPrintLokal(); });
        }, 250);
    });
    </script>
</body>
</html>