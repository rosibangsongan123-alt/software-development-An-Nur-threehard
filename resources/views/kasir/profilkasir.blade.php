<?php
// Halaman Profil Kasir - Toko Sepatu An-Nur
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kasir - Toko Sepatu AN-NUR</title>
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
                    <i class="bi bi-person-circle fs-5"></i>
                </button>
            </div>
        </header>

        <!-- MAIN CONTENT (Melebar Penuh / Full Width) -->
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container-fluid" style="max-width: 1400px;">
            
            <!-- Card Profil Kasir Utama (Foto Bulat Berwajah & Melebar) -->
            <div class="wf-box-solid p-4 p-md-5 text-center mb-4 bg-white shadow-sm">
                <div class="mb-3">
                    <!-- Foto Profil Bulat dengan Avatar Wajah Orang -->
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center overflow-hidden shadow-sm bg-light" style="width: 110px; height: 110px; border: 3px solid var(--gold-border);">
                        <!-- Menggunakan Ikon Avatar Wajah Kasir (Bisa diganti <img src="../aset/kasir.jpg">) -->
                        <i class="bi bi-person-circle display-1" style="color: var(--gold-primary);"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1 text-dark">Kasir Toko</h3>
                <span class="badge px-3 py-2 rounded-pill border" style="background-color: var(--gold-soft-bg); border-color: var(--gold-border) !important; color: var(--gold-hover); font-size: 13px;">
                    Petugas Kasir Pusat ( Kediri )
                </span>
            </div>

            <!-- Informasi Kontak Kasir (Full Width Layout) -->
            <div class="wf-box-solid p-4 p-md-5 mb-4 bg-white shadow-sm">
                <h5 class="fw-bold mb-4 border-bottom pb-3 text-dark" style="border-color: var(--gold-border) !important;">
                    <i class="bi bi-card-heading me-2" style="color: var(--gold-primary);"></i>Informasi Kontak & Akun
                </h5>
                <div class="row g-4">
                    <div class="col-12 col-md-4">
                        <div class="d-flex align-items-start gap-3 text-dark p-3 rounded-3" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                            <div class="fs-4 mt-1" style="color: var(--gold-primary);"><i class="bi bi-envelope-fill"></i></div>
                            <div>
                                <small class="text-muted fw-bold d-block" style="font-size: 12px;">Email Akun</small>
                                <span class="fw-bold" style="font-size: 15px;">kasir@an-nur.com</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="d-flex align-items-start gap-3 text-dark p-3 rounded-3" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                            <div class="fs-4 mt-1" style="color: var(--gold-primary);"><i class="bi bi-telephone-fill"></i></div>
                            <div>
                                <small class="text-muted fw-bold d-block" style="font-size: 12px;">No. Telepon / WA</small>
                                <span class="fw-bold" style="font-size: 15px;">081234567890</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="d-flex align-items-start gap-3 text-dark p-3 rounded-3" style="background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                            <div class="fs-4 mt-1" style="color: var(--gold-primary);"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <small class="text-muted fw-bold d-block" style="font-size: 12px;">Lokasi Kasir</small>
                                <span class="fw-bold" style="font-size: 15px;">Jl. Raya Kediri No. 123, Pusat</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Tautan Aksi -->
            <div class="row g-3 mb-5">
                <div class="col-12 col-md-4">
                    <a href="#" class="wf-box-solid p-3 d-flex align-items-center justify-content-between text-decoration-none text-dark bg-white shadow-sm h-100">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-headset fs-4" style="color: var(--gold-primary);"></i>
                            <span class="fw-bold" style="font-size: 14px;">Hubungi Admin</span>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                </div>
                <div class="col-12 col-md-4">
                    <a href="#" class="wf-box-solid p-3 d-flex align-items-center justify-content-between text-decoration-none text-dark bg-white shadow-sm h-100">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-file-earmark-text fs-4" style="color: var(--gold-primary);"></i>
                            <span class="fw-bold" style="font-size: 14px;">Syarat & Ketentuan</span>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                </div>
                <div class="col-12 col-md-4">
                    <a href="login.php" class="wf-box-solid p-3 d-flex align-items-center justify-content-between text-decoration-none text-danger bg-white shadow-sm h-100">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-box-arrow-right fs-4"></i>
                            <span class="fw-bold" style="font-size: 14px;">Keluar dari Akun</span>
                        </div>
                        <i class="bi bi-chevron-right"></i>
                    </a>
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
            <div class="nav flex-column">
                <a href="dashboardK.php" class="nav-link-wf">
                    <i class="bi bi-grid-1x2-fill fs-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="pindai_code.php" class="nav-link-wf">
                    <i class="bi bi-qr-code-scan fs-5"></i>
                    <span>Pindai Barcode</span>
                </a>
                <a href="kasir.php" class="nav-link-wf">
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