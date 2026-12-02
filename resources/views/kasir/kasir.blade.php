<?php
// Halaman Kasir - Toko Sepatu An-Nur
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
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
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
                        <img src="../aset/logo.png" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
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
                        <span class="fw-bold text-dark" style="font-size: 13px;">Keranjang Belanja (2 Item)</span>
                    </div>

                    <div class="wf-box-solid p-3 mb-3 d-flex align-items-center justify-content-between bg-white shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <div class="wf-box rounded-2 d-flex align-items-center justify-content-center text-muted bg-light border" style="width: 55px; height: 55px; font-size: 9px;">
                                [ GAMBAR ]
                            </div>
                            <div>
                                <span class="fw-bold d-block text-dark" style="font-size: 14px; line-height: 1.3;">Sepatu Sneaker Warrior Hitam (42)</span>
                                <strong class="text-dark">Rp 120.000</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm wf-btn-light py-0 px-2 shadow-sm" style="font-size: 12px;">-</button>
                            <span class="fw-bold px-1 text-dark" style="font-size: 14px;">1</span>
                            <button class="btn btn-sm wf-btn-light py-0 px-2 shadow-sm" style="font-size: 12px;">+</button>
                        </div>
                    </div>

                    <div class="wf-box-solid p-3 mb-3 d-flex align-items-center justify-content-between bg-white shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <div class="wf-box rounded-2 d-flex align-items-center justify-content-center text-muted bg-light border" style="width: 55px; height: 55px; font-size: 9px;">
                                [ GAMBAR ]
                            </div>
                            <div>
                                <span class="fw-bold d-block text-dark" style="font-size: 14px; line-height: 1.3;">Sandal Swallow Biru (40)</span>
                                <strong class="text-dark">Rp 25.000</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm wf-btn-light py-0 px-2 shadow-sm" style="font-size: 12px;">-</button>
                            <span class="fw-bold px-1 text-dark" style="font-size: 14px;">2</span>
                            <button class="btn btn-sm wf-btn-light py-0 px-2 shadow-sm" style="font-size: 12px;">+</button>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-lg-5">
                    <div class="mb-2">
                        <span class="fw-bold text-dark" style="font-size: 13px;">Metode Bayar</span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <button class="btn w-100 wf-btn-dark py-2 shadow-sm" style="font-size: 13px;">Tunai</button>
                        </div>
                        <div class="col-4">
                            <button class="btn w-100 wf-btn-light py-2 shadow-sm" style="font-size: 13px;">Transfer</button>
                        </div>
                        <div class="col-4">
                            <button class="btn w-100 wf-btn-light py-2 shadow-sm" style="font-size: 13px;">QRIS</button>
                        </div>
                    </div>

                    <div class="wf-box-solid p-3 mb-3 bg-white shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-muted" style="font-size: 13px;">Subtotal:</span>
                            <span class="fw-bold text-dark" style="font-size: 13px;">Rp 170.000</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2" style="border-color: var(--gold-border) !important;">
                            <strong class="fs-6 text-dark">TOTAL:</strong>
                            <strong class="fs-5 text-dark">Rp 170.000</strong>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="transaksi.php" class="btn wf-btn-dark py-3 shadow-sm text-decoration-none text-center fw-bold text-uppercase" style="border-radius: 12px; font-size: 14px; letter-spacing: 1px;">BAYAR & CETAK</a>
                        <div class="row g-2">
                            <div class="col-6">
                                <button class="btn w-100 wf-btn-light py-2 shadow-sm fw-bold text-dark" style="font-size: 13px; border-radius: 10px;">Batal</button>
                            </div>
                            <div class="col-6">
                                <button class="btn w-100 wf-btn-light py-2 shadow-sm fw-bold text-dark" style="font-size: 13px; border-radius: 10px;">Simpan Draft</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- OFFCANVAS SIDEBAR -->
    <div class="offcanvas offcanvas-start offcanvas-sidebar bg-white" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
        <div class="offcanvas-header border-bottom px-4 py-3" style="border-color: var(--gold-border) !important;">
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 40px; height: 40px;">
                    <img src="../aset/logo.png" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                </div>
                <h5 class="offcanvas-title fw-bold mb-0 text-dark" id="sidebarMenuLabel" style="font-size: 18px; letter-spacing: 0.5px;">AN-NUR KASIR</h5>
            </div>
            <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-3 py-4 d-flex flex-column justify-content-between">
            <div>
                <div class="nav flex-column">
                    <a href="dashboardK.php" class="nav-link-wf">
                        <i class="bi bi-grid-1x2-fill fs-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="pindai_code.php" class="nav-link-wf">
                        <i class="bi bi-qr-code-scan fs-5"></i>
                        <span>Pindai Barcode</span>
                    </a>
                    <a href="kasir.php" class="nav-link-wf active">
                        <i class="bi bi-calculator fs-5"></i>
                        <span>Pembayaran</span>
                    </a>
                    <a href="halproduk.php" class="nav-link-wf">
                        <i class="bi bi-box-seam fs-5"></i>
                        <span>Produk</span>
                    </a>
                    <a href="tutup_kasir.php" class="nav-link-wf">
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
</body>
</html>